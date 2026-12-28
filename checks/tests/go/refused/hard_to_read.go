package price

// Refused: cognitive complexity

// Read reads.
func Read(rows []int) int {
	n := 0

	for _, x := range rows {
		if x > 1 && x < 5 || x == 9 {
			n++
		} else if x > 20 {
			n--
		} else {
			n += 2
		}
	}

	for _, x := range rows {
		if x > 1 && x < 5 || x == 9 {
			n++
		} else {
			n--
		}
	}

	if n > 5 && n < 9 || n == 4 {
		n++
	}

	return n
}
