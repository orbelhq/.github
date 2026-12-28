package price

// Refused: is not checked

import (
	"strconv"
)

// Number reads a number.
func Number(text string) int {
	number, _ := strconv.Atoi(text)

	return number
}
