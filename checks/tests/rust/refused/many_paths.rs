//! An example.
// Refused: paths, and the limit is 10

/// An example.
#[must_use]
pub fn name(n: u8) -> &'static str {
    match n {
        0 => "0",
        1 => "1",
        2 => "2",
        3 => "3",
        4 => "4",
        5 => "5",
        6 => "6",
        7 => "7",
        8 => "8",
        9 => "9",
        _ if n > 20 && n < 30 => "a",
        _ => "",
    }
}
