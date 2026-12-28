package price

// Refused: no required module provides package

import (
	"github.com/google/uuid"
)

// ID makes an identifier.
func ID() string {
	return uuid.NewString()
}
