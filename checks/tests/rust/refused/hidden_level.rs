//! An example.
// Refused: has 3 levels of nesting

/// An example.
#[must_use]
pub fn sum(rows: &[Vec<u32>]) -> u32 {
    let mut sum = 0;

    for row in rows {
        let mut add = || {
            for cell in row {
                if *cell > 0 {
                    sum += cell;
                }
            }
        };
        add();
    }

    sum
}
