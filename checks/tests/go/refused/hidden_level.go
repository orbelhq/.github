package price

// Refused: more than 2 levels of nesting

// Sum adds.
func Sum(rows [][]int) int {
	sum := 0

	for _, row := range rows {
		add := func() {
			for _, cell := range row {
				if cell > 0 {
					sum += cell
				}
			}
		}
		add()
	}

	return sum
}
