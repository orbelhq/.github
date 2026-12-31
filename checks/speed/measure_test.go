package main

import "testing"

func TestKeepsTheMiddleOfTheRounds(t *testing.T) {
	cases := map[string]struct {
		ratios   []float64
		expected float64
	}{
		"an odd number":  {[]float64{1.25, 9, 1, 0.5, 1.5}, 1.25},
		"an even number": {[]float64{9, 1, 1.5, 0.5}, 1.25},
	}

	for name, one := range cases {
		t.Run(name, func(t *testing.T) {
			if found := median(one.ratios); found != one.expected {
				t.Errorf("%v, not %v", found, one.expected)
			}
		})
	}
}
