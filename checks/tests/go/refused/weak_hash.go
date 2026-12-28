package price

// Refused: weak cryptographic primitive

import (
	"crypto/md5"
	"fmt"
)

// Key makes a key.
func Key(text string) string {
	return fmt.Sprintf("%x", md5.Sum([]byte(text)))
}
