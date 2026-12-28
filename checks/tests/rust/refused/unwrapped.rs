//! An example.
// Refused: unwrap()

/// An example.
#[must_use]
pub fn number(text: &str) -> u8 {
    text.parse().unwrap()
}
