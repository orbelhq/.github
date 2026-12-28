//! An example.
// Refused: this closure has 4 parameters

/// An example.
#[must_use]
pub fn sum() -> u8 {
    let add = |a: u8, b: u8, c: u8, d: u8| a + b + c + d;

    add(1, 2, 3, 4)
}
