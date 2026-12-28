package price

// Refused: this function has 4 parameters

// Adder adds.
func Adder() func(int, int, int, int) int {
	return func(a, b, c, d int) int { return a + b + c + d }
}
