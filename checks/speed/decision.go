package main

import (
	"fmt"
	"strings"
)

// limit is the time of the new version for one second of the version before.
const limit = 1.10

// measures holds, for one call, the three results of the new version against the version before.
type measures [3]float64

// isSlower wants every measure over the limit: a shared machine is sometimes busy with something else.
func (m measures) isSlower() bool {
	for _, one := range m {
		if one < limit {
			return false
		}
	}

	return true
}

func (m measures) String() string {
	texts := make([]string, len(m))
	for number, one := range m {
		texts[number] = fmt.Sprintf("%+.1f%%", (one-1)*100)
	}

	return strings.Join(texts, ", ") + " of time for each request"
}
