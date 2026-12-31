// Command speed compares two running servers of the same API, and refuses the second one when it is slower.
package main

import (
	"context"
	"encoding/json"
	"errors"
	"fmt"
	"io"
	"os"
	"strings"
	"time"
)

func main() {
	speed := program{
		each:   effort{callers: 4, during: 250 * time.Millisecond, rounds: 10, timeout: 10 * time.Second},
		calls:  os.Stdin,
		report: os.Stdout,
	}

	if err := speed.run(context.Background(), os.Args[1:]); err != nil {
		fmt.Fprintln(os.Stderr, err)
		os.Exit(1)
	}
}

type program struct {
	each   effort
	calls  io.Reader
	report io.Writer
}

func (p program) run(ctx context.Context, addresses []string) error {
	if len(addresses) != 2 {
		return errors.New("usage: speed <address of the version before> <address of the new one> < calls.json")
	}

	calls, err := p.readCalls()
	if err != nil {
		return err
	}

	both := versions{before: newServer(addresses[0], p.each), after: newServer(addresses[1], p.each)}

	found, err := both.compare(ctx, p.each, calls)
	if err != nil {
		return err
	}

	var slower []string

	for number, one := range calls {
		if _, err := fmt.Fprintf(p.report, "%s: %s\n", one, found[number]); err != nil {
			return err
		}

		if found[number].isSlower() {
			slower = append(slower, one.String())
		}
	}

	if len(slower) > 0 {
		return fmt.Errorf("slower by 10%% or more, on three measures: %s", strings.Join(slower, ", "))
	}

	return nil
}

// readCalls reads a list such as [{"method": "GET", "path": "/v1/parcels"}].
func (p program) readCalls() ([]call, error) {
	list := json.NewDecoder(p.calls)
	list.DisallowUnknownFields()

	var calls []call
	if err := list.Decode(&calls); err != nil {
		return nil, fmt.Errorf("the list of calls: %w", err)
	}

	if len(calls) == 0 {
		return nil, errors.New("the list names no call")
	}

	for _, one := range calls {
		if one.Method == "" || one.Path == "" {
			return nil, errors.New("each call of the list needs a method and a path")
		}
	}

	return calls, nil
}
