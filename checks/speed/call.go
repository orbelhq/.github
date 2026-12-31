package main

import (
	"context"
	"errors"
	"fmt"
	"io"
	"net/http"
	"strings"
)

// call is one request that both versions receive, again and again.
type call struct {
	Method string `json:"method"`
	Path   string `json:"path"`
	Body   string `json:"body"`
}

func (c call) String() string {
	return c.Method + " " + c.Path
}

// send accepts only a success: a refusal costs less time than the real work.
func (c call) send(ctx context.Context, to server) error {
	request, err := http.NewRequestWithContext(ctx, c.Method, to.address+c.Path, strings.NewReader(c.Body))
	if err != nil {
		return err
	}

	request.Header.Set("Content-Type", "application/json")

	response, err := to.client.Do(request)
	if err != nil {
		return err
	}

	_, unread := io.Copy(io.Discard, response.Body)
	if err := errors.Join(unread, response.Body.Close()); err != nil {
		return fmt.Errorf("%s: %w", request.URL, err)
	}

	if response.StatusCode >= http.StatusMultipleChoices {
		return fmt.Errorf("%s %s answered %d", c.Method, request.URL, response.StatusCode)
	}

	return nil
}
