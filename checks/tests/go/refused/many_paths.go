package price

// Refused: cyclomatic complexity

// Name names.
func Name(n int) string {
	if n == 0 {
		return "0"
	}

	if n == 1 {
		return "1"
	}

	if n == 2 {
		return "2"
	}

	if n == 3 {
		return "3"
	}

	if n == 4 {
		return "4"
	}

	if n == 5 {
		return "5"
	}

	if n == 6 {
		return "6"
	}

	if n == 7 {
		return "7"
	}

	if n == 8 {
		return "8"
	}

	if n > 20 && n < 30 {
		return "a"
	}

	return ""
}
