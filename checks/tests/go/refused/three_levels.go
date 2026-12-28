package price

// Refused: more than 2 levels of nesting

// Sum adds.
func Sum(rows [][]int) int {
	sum := 0

	for _, row := range rows {
		for _, cell := range row {
			if cell > 0 {
				sum += cell
			}
		}
	}

	return sum
}
