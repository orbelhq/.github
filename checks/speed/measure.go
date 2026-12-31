package main

import (
	"context"
	"slices"
	"time"
)

// effort says how long to measure, and with how many callers at once.
type effort struct {
	callers int
	during  time.Duration
	// rounds is how many times a measure calls both versions, one after the other.
	rounds  int
	timeout time.Duration
}

type versions struct{ before, after server }

// compare takes the whole list three times: a disturbance rarely lasts long enough to touch each measure of a call.
func (v versions) compare(ctx context.Context, each effort, calls []call) ([]measures, error) {
	found := make([]measures, len(calls))

	for turn := range len(measures{}) {
		ratios, err := v.measureEach(ctx, each, calls)
		if err != nil {
			return nil, err
		}

		for number, ratio := range ratios {
			found[number][turn] = ratio
		}
	}

	return found, nil
}

func (v versions) measureEach(ctx context.Context, each effort, calls []call) ([]float64, error) {
	ratios := make([]float64, len(calls))

	for number, one := range calls {
		ratio, err := v.measure(ctx, each, one)
		if err != nil {
			return nil, err
		}

		ratios[number] = ratio
	}

	return ratios, nil
}

// measure keeps the middle one of several comparisons: a short disturbance only changes a few of them.
func (v versions) measure(ctx context.Context, each effort, one call) (float64, error) {
	ratios := make([]float64, each.rounds)

	for number := range ratios {
		order := []server{v.before, v.after}
		if number%2 == 1 {
			slices.Reverse(order)
		}

		times, err := one.timesAt(ctx, each, order)
		if err != nil {
			return 0, err
		}

		ratios[number] = float64(times[v.after]) / float64(times[v.before])
	}

	return median(ratios), nil
}

func median(ratios []float64) float64 {
	slices.Sort(ratios)

	return (ratios[(len(ratios)-1)/2] + ratios[len(ratios)/2]) / 2
}
