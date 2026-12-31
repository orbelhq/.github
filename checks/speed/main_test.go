package main

import (
	"io"
	"net"
	"net/http"
	"net/http/httptest"
	"strings"
	"sync"
	"sync/atomic"
	"testing"
	"time"
)

const (
	fast = 5 * time.Millisecond
	slow = 10 * time.Millisecond
)

func shortEffort() effort {
	return effort{callers: 3, during: 20 * time.Millisecond, rounds: 4, timeout: time.Second}
}

func answersAfter(t *testing.T, wait time.Duration) string {
	t.Helper()

	return serve(t, func(http.ResponseWriter, *http.Request) { time.Sleep(wait) })
}

func serve(t *testing.T, answer http.HandlerFunc) string {
	t.Helper()

	running := httptest.NewServer(answer)
	t.Cleanup(running.Close)

	return running.URL
}

type trial struct{ calls, before, after string }

// compared gives the report, then the refusal, which is empty when there is none.
func compared(t *testing.T, one trial) (string, string) {
	t.Helper()

	var report strings.Builder

	tried := program{each: shortEffort(), calls: strings.NewReader(one.calls), report: &report}
	if err := tried.run(t.Context(), []string{one.before, one.after}); err != nil {
		return report.String(), err.Error()
	}

	return report.String(), ""
}

func TestAcceptsAFasterVersion(t *testing.T) {
	calls := `[{"method": "GET", "path": "/v1/parcels"}]`
	report, refusal := compared(t, trial{calls, answersAfter(t, slow), answersAfter(t, fast)})

	if refusal != "" {
		t.Error(refusal)
	}

	if !strings.HasPrefix(report, "GET /v1/parcels: -") {
		t.Error(report)
	}
}

func TestNamesTheCallThatIsSlower(t *testing.T) {
	calls := `[{"method": "GET", "path": "/v1/parcels"}, {"method": "GET", "path": "/v1/slow"}]`
	after := serve(t, func(_ http.ResponseWriter, request *http.Request) {
		if request.URL.Path == "/v1/slow" {
			time.Sleep(slow)
		}
	})

	before := serve(t, func(_ http.ResponseWriter, request *http.Request) {
		if request.URL.Path == "/v1/parcels" {
			time.Sleep(slow)
		}
	})

	_, refusal := compared(t, trial{calls, before, after})

	if refusal != "slower by 10% or more, on three measures: GET /v1/slow" {
		t.Errorf("%q", refusal)
	}
}

func TestSendsTheBodyOfTheCall(t *testing.T) {
	address := serve(t, func(response http.ResponseWriter, request *http.Request) {
		body, err := io.ReadAll(request.Body)
		if err != nil || string(body) != `{"sender": "Aya"}` || request.Header.Get("Content-Type") != "application/json" {
			response.WriteHeader(http.StatusBadRequest)
		}
	})

	calls := `[{"method": "POST", "path": "/v1/parcels", "body": "{\"sender\": \"Aya\"}"}]`
	if _, refusal := compared(t, trial{calls, address, address}); refusal != "" {
		t.Error(refusal)
	}
}

func TestChangesWhichVersionIsCalledFirst(t *testing.T) {
	var (
		lock     sync.Mutex
		last     string
		switches int
	)

	note := func(name string) string {
		return serve(t, func(http.ResponseWriter, *http.Request) {
			lock.Lock()
			defer lock.Unlock()

			if last != name {
				switches++
			}

			last = name
		})
	}

	compared(t, trial{`[{"method": "GET", "path": "/"}]`, note("before"), note("after")})

	// Two rounds that follow each other begin and end with the same version.
	if expected := 3*shortEffort().rounds + 1; switches != expected {
		t.Errorf("%d switches, not %d", switches, expected)
	}
}

func TestKeepsOneConnectionForEachCaller(t *testing.T) {
	var opened atomic.Int64

	running := httptest.NewUnstartedServer(http.HandlerFunc(func(http.ResponseWriter, *http.Request) {
		time.Sleep(time.Millisecond)
	}))
	running.Config.ConnState = func(_ net.Conn, state http.ConnState) {
		if state == http.StateNew {
			opened.Add(1)
		}
	}

	running.Start()
	t.Cleanup(running.Close)

	if _, refusal := compared(t, trial{oneCall, running.URL, answersAfter(t, 0)}); refusal != "" {
		t.Error(refusal)
	}

	if expected := int64(shortEffort().callers); opened.Load() != expected {
		t.Errorf("%d connections, not %d", opened.Load(), expected)
	}
}
