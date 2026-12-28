//! An example.
// Refused: Clone found

use crate::price::PriceError;

/// An example.
pub struct Cost {
    cents: u64,
    currency: String,
}

impl Cost {
    /// Makes a cost.
    #[must_use]
    pub fn new(cents: u64, currency: &str) -> Self {
        Self {
            cents,
            currency: currency.to_owned(),
        }
    }

    /// The amount.
    #[must_use]
    pub fn cents(&self) -> u64 {
        self.cents
    }

    /// Adds costs of the same currency.
    ///
    /// # Errors
    ///
    /// Refuses a cost in another currency.
    pub fn total(currency: &str, costs: &[Self]) -> Result<Self, PriceError> {
        let mut total = Self::new(0, currency);

        for cost in costs {
            if cost.currency != currency {
                return Err(PriceError::Currency);
            }

            total.cents += cost.cents;
        }

        Ok(total)
    }
}
