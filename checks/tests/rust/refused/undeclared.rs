//! An example.
// Refused: unresolved

/// An example.
#[must_use]
pub fn id() -> String {
    uuid::Uuid::now_v7().to_string()
}
