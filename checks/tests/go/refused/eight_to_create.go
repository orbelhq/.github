package price

// Refused: this function has 8 parameters

// Parcel is a box.
type Parcel struct{ size int }

// NewParcel makes a box.
func NewParcel(a, b, c, d, e, f, g, h int) Parcel {
	return Parcel{size: a + b + c + d + e + f + g + h}
}
