package price

// Refused: if block ends with a return statement

// Sign gives the sign.
func Sign(n int) string {
	if n < 0 {
		return "-"
	} else {
		return "+"
	}
}
