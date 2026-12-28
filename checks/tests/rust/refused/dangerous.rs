//! An example.
// Refused: unsafe

/// An example.
#[must_use]
pub fn first(all: &[u8]) -> u8 {
    unsafe { *all.as_ptr() }
}
