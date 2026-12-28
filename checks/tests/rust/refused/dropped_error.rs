//! An example.
// Refused: non-binding `let` on

/// An example.
pub fn clean(path: &str) {
    let _ = std::fs::remove_file(path);
}
