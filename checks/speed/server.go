package main

import "net/http"

type server struct {
	address string
	client  *http.Client
}

func newServer(address string, each effort) server {
	return server{address: address, client: &http.Client{
		Timeout:   each.timeout,
		Transport: &http.Transport{MaxIdleConnsPerHost: each.callers},
		// A redirection is not the answer of the call: following it measures another one.
		CheckRedirect: func(*http.Request, []*http.Request) error { return http.ErrUseLastResponse },
	}}
}
