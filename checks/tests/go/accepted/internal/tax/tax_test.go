package tax_test

import (
	"testing"

	"example.com/accepted/internal/tax"
)

func TestTakesTheTaxOutOfAPrice(t *testing.T) {
	if got := tax.Included(600); got != 100 {
		t.Fatalf("got %d, want 100", got)
	}
}
