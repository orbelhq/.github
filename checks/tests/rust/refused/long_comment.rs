//! An example.
// Refused: This comment is longer than two lines

/// The amount is kept in cents, because a number with a point loses some of them in a long addition,
/// which the customer would then see on an invoice, and which the accounting would refuse at the end
/// of the month, when nobody remembers how it was calculated.
#[must_use]
pub fn long_comment(n: u32) -> u32 {
    n
}
