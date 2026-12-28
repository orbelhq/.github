// Package price adds amounts of the same currency.
package price

import "errors"

// ErrNegative refuses an amount under zero.
var ErrNegative = errors.New("a price is never negative")

// ErrCurrency refuses to add two currencies.
var ErrCurrency = errors.New("two currencies are never added")

// Price is an amount in the smallest unit of its currency, such as cents.
type Price struct {
	cents    int
	currency string
}

// New refuses a negative amount.
func New(cents int, currency string) (Price, error) {
	if cents < 0 {
		return Price{}, ErrNegative
	}

	return Price{cents: cents, currency: currency}, nil
}

// Cents is the amount.
func (p Price) Cents() int {
	return p.cents
}

// Total adds prices of the same currency.
func Total(currency string, prices []Price) (Price, error) {
	total := Price{currency: currency}

	for _, price := range prices {
		if price.currency != currency {
			return Price{}, ErrCurrency
		}

		total.cents += price.cents
	}

	return total, nil
}

// Spread counts the cheap, the usual and the expensive prices.
func Spread(prices []Price) (cheap, usual, expensive int) {
	for _, price := range prices {
		if price.cents < 100 {
			cheap++
		} else if price.cents < 1000 {
			usual++
		} else if price.cents < 100000 {
			expensive++
		}
	}

	return cheap, usual, expensive
}
