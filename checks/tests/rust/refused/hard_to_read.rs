//! An example.
// Refused: points of cognitive complexity

/// An example.
#[must_use]
pub fn read(rows: &[u32]) -> u32 {
    let mut n = 0;

    for x in rows {
        if *x > 1 && *x < 5 || *x == 9 {
            n += 1;
        } else if *x > 20 {
            n += 2;
        } else {
            n += 3;
        }
    }

    for x in rows {
        if *x > 1 && *x < 5 || *x == 9 {
            n += 1;
        } else {
            n += 2;
        }
    }

    if n > 5 && n < 9 || n == 4 {
        n += 1;
    }

    n
}
