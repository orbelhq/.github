package main

import "testing"

func TestRefusesOnlyThreeSlowMeasures(t *testing.T) {
	cases := map[string]struct {
		found measures
		slow  bool
	}{
		"three at the limit":         {measures{1.10, 1.10, 1.10}, true},
		"three over the limit":       {measures{1.12, 1.30, 1.11}, true},
		"three just under the limit": {measures{1.099, 1.099, 1.099}, false},
		"two of the three are slow":  {measures{1.30, 1.09, 1.30}, false},
		"one of the three is slow":   {measures{1.00, 1.00, 1.30}, false},
		"the new version is faster":  {measures{0.80, 0.85, 0.80}, false},
	}

	for name, one := range cases {
		t.Run(name, func(t *testing.T) {
			if one.found.isSlower() != one.slow {
				t.Errorf("%s: isSlower is %t", one.found, !one.slow)
			}
		})
	}
}

func TestWritesTheDifferenceOfEachMeasure(t *testing.T) {
	const expected = "+12.0%, -5.0%, +0.0% of time for each request"

	if text := (measures{1.12, 0.95, 1}).String(); text != expected {
		t.Errorf("%q, not %q", text, expected)
	}
}
