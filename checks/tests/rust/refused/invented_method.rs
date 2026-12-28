//! An example.
// Refused: no method named `format`

/// An example.
#[must_use]
pub fn show(price: &crate::price::Price) -> String {
    price.format()
}
