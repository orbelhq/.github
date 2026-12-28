package price_test

import (
	"errors"
	"testing"

	"example.com/accepted/price"
)

func TestTotalAddsEveryPrice(t *testing.T) {
	total, err := price.Total("EUR", []price.Price{euros(t, 200), euros(t, 50)})
	if err != nil || total.Cents() != 250 {
		t.Fatalf("got %d and %v, want 250", total.Cents(), err)
	}
}

func TestTotalRefusesAnotherCurrency(t *testing.T) {
	_, err := price.Total("USD", []price.Price{euros(t, 200)})
	if !errors.Is(err, price.ErrCurrency) {
		t.Fatalf("got %v, want %v", err, price.ErrCurrency)
	}
}

func TestNewRefusesANegativeAmount(t *testing.T) {
	_, err := price.New(-1, "EUR")
	if !errors.Is(err, price.ErrNegative) {
		t.Fatalf("got %v, want %v", err, price.ErrNegative)
	}
}

func TestSpreadCountsEachKind(t *testing.T) {
	cheap, usual, expensive := price.Spread([]price.Price{euros(t, 50), euros(t, 500), euros(t, 5000)})
	if cheap != 1 || usual != 1 || expensive != 1 {
		t.Fatalf("got %d, %d and %d, want one of each", cheap, usual, expensive)
	}
}

func euros(t *testing.T, cents int) price.Price {
	t.Helper()

	made, err := price.New(cents, "EUR")
	if err != nil {
		t.Fatal(err)
	}

	return made
}
