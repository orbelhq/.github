package price

// Refused: lines are duplicate of

// Cost is an amount in the smallest unit of its currency, such as cents.
type Cost struct {
	cents    int
	currency string
}

// NewCost refuses a negative amount.
func NewCost(cents int, currency string) (Cost, error) {
	if cents < 0 {
		return Cost{}, ErrNegative
	}

	return Cost{cents: cents, currency: currency}, nil
}

// Cents is the amount.
func (p Cost) Cents() int {
	return p.cents
}

// Whole adds costs of the same currency.
func Whole(currency string, costs []Cost) (Cost, error) {
	total := Cost{currency: currency}

	for _, cost := range costs {
		if cost.currency != currency {
			return Cost{}, ErrCurrency
		}

		total.cents += cost.cents
	}

	return total, nil
}
