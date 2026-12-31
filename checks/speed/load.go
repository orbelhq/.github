package main

import (
	"context"
	"time"
)

type outcome struct {
	sent  int
	fault error
}

func (c call) timesAt(ctx context.Context, each effort, order []server) (map[server]time.Duration, error) {
	times := make(map[server]time.Duration, len(order))

	for _, version := range order {
		took, err := c.timeAt(ctx, each, version)
		if err != nil {
			return nil, err
		}

		times[version] = took
	}

	return times, nil
}

// timeAt gives the average time of one request, when several callers send theirs one after the other.
func (c call) timeAt(ctx context.Context, each effort, to server) (time.Duration, error) {
	start := time.Now()
	outcomes := make(chan outcome, each.callers)

	for range each.callers {
		go func() {
			sent, err := c.sendUntil(ctx, start.Add(each.during), to)
			outcomes <- outcome{sent: sent, fault: err}
		}()
	}

	total := 0

	for range each.callers {
		result := <-outcomes
		if result.fault != nil {
			return 0, result.fault
		}

		total += result.sent
	}

	return time.Since(start) * time.Duration(each.callers) / time.Duration(total), nil
}

// sendUntil sends once at least, and gives the number of requests that were sent.
func (c call) sendUntil(ctx context.Context, end time.Time, to server) (int, error) {
	for sent := 1; ; sent++ {
		if err := c.send(ctx, to); err != nil {
			return 0, err
		}

		if !time.Now().Before(end) {
			return sent, nil
		}
	}
}
