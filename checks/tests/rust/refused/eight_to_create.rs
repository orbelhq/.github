//! An example.
// Refused: has 8 parameters, and the limit is 7

/// A box.
pub struct Parcel(u8);

impl Parcel {
    /// Makes it.
    #[must_use]
    pub fn new(a: u8, b: u8, c: u8, d: u8, e: u8, f: u8, g: u8, h: u8) -> Self {
        Self(a + b + c + d + e + f + g + h)
    }
}
