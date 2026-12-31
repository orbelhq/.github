package main

import (
	"errors"
	"net/http"
	"strings"
	"testing"
)

const oneCall = `[{"method": "GET", "path": "/v1/parcels"}]`

func expectRefusal(t *testing.T, expected string, one trial) {
	t.Helper()

	if _, refusal := compared(t, one); !strings.Contains(refusal, expected) {
		t.Errorf("%q, without %q", refusal, expected)
	}
}

func TestAsksForTwoAddresses(t *testing.T) {
	err := program{}.run(t.Context(), []string{"http://localhost:8080"})

	if err == nil || !strings.HasPrefix(err.Error(), "usage: speed") {
		t.Error(err)
	}
}

func TestRefusesAWrongListOfCalls(t *testing.T) {
	address := answersAfter(t, 0)

	expectRefusal(t, "invalid character", trial{"GET /v1/parcels", address, address})
	expectRefusal(t, "names no call", trial{"[]", address, address})
	expectRefusal(t, `unknown field "metod"`, trial{`[{"metod": "GET", "path": "/"}]`, address, address})
	expectRefusal(t, "needs a method and a path", trial{`[{"path": "/"}]`, address, address})
	expectRefusal(t, "needs a method and a path", trial{`[{"method": "GET"}]`, address, address})
	expectRefusal(t, "invalid method", trial{`[{"method": "GET IT", "path": "/"}]`, address, address})
}

func TestRefusesAnErrorOfEitherVersion(t *testing.T) {
	right := answersAfter(t, 0)
	wrong := serve(t, func(response http.ResponseWriter, _ *http.Request) {
		response.WriteHeader(http.StatusServiceUnavailable)
	})

	expectRefusal(t, "GET "+wrong+"/v1/parcels answered 503", trial{oneCall, wrong, right})
	expectRefusal(t, "GET "+wrong+"/v1/parcels answered 503", trial{oneCall, right, wrong})
}

func TestRefusesAVersionThatIsNotStarted(t *testing.T) {
	expectRefusal(t, "connection refused", trial{oneCall, "http://127.0.0.1:1", answersAfter(t, 0)})
}

func TestRefusesAnAnswerThatIsCut(t *testing.T) {
	cut := serve(t, func(response http.ResponseWriter, _ *http.Request) {
		response.Header().Set("Content-Length", "10")
	})

	expectRefusal(t, "unexpected EOF", trial{oneCall, cut, cut})
}

func TestRefusesAVersionThatNeverAnswers(t *testing.T) {
	silent := serve(t, func(_ http.ResponseWriter, request *http.Request) { <-request.Context().Done() })

	expectRefusal(t, "Client.Timeout exceeded", trial{oneCall, answersAfter(t, 0), silent})
}

func TestRefusesARedirection(t *testing.T) {
	elsewhere := serve(t, func(response http.ResponseWriter, request *http.Request) {
		if request.URL.Path != "/elsewhere" {
			http.Redirect(response, request, "/elsewhere", http.StatusFound)
		}
	})

	expectRefusal(t, "answered 302", trial{oneCall, elsewhere, elsewhere})
}

type closedFile struct{}

func (closedFile) Write([]byte) (int, error) { return 0, errors.New("closed") }

func TestSaysThatTheReportCannotBeWritten(t *testing.T) {
	address := answersAfter(t, 0)
	tried := program{each: shortEffort(), calls: strings.NewReader(oneCall), report: closedFile{}}

	if err := tried.run(t.Context(), []string{address, address}); err == nil || err.Error() != "closed" {
		t.Error(err)
	}
}
