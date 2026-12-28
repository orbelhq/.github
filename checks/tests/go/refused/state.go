package price

// Refused: is a global variable

var calls int

// Call counts the calls.
func Call() int {
	calls++

	return calls
}
