//! An example.
// Refused: has 4 parameters, and the limit is 3

/// An example.
#[must_use]
pub fn send(to: u8, from: u8, title: u8, text: u8) -> u8 {
    to + from + title + text
}
