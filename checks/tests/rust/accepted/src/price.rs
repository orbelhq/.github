//! Prices of the same currency.

use std::fmt;

/// An amount in the smallest unit of its currency, such as cents.
#[derive(Clone, Debug, PartialEq, Eq)]
pub struct Price {
    cents: u64,
    currency: String,
}

/// Why a price is refused.
#[derive(Clone, Copy, Debug, PartialEq, Eq)]
pub enum PriceError {
    /// Two currencies are never added.
    Currency,
}

impl fmt::Display for PriceError {
    fn fmt(&self, formatter: &mut fmt::Formatter<'_>) -> fmt::Result {
        match self {
            Self::Currency => formatter.write_str("two currencies are never added"),
        }
    }
}

impl std::error::Error for PriceError {}

impl Price {
    /// Makes a price.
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

    /// Adds prices of the same currency.
    ///
    /// # Errors
    ///
    /// Refuses a price in another currency.
    pub fn total(currency: &str, prices: &[Self]) -> Result<Self, PriceError> {
        let mut total = Self::new(0, currency);

        for price in prices {
            if price.currency != currency {
                return Err(PriceError::Currency);
            }

            total.cents += price.cents;
        }

        Ok(total)
    }
}

/// Counts the cheap, the usual and the expensive prices.
#[must_use]
pub fn spread(prices: &[Price]) -> [usize; 3] {
    let (mut cheap, mut usual, mut expensive) = (0, 0, 0);

    for price in prices {
        if price.cents < 100 {
            cheap += 1;
        } else if price.cents < 1_000 {
            usual += 1;
        } else {
            expensive += 1;
        }
    }

    [cheap, usual, expensive]
}

#[cfg(test)]
mod tests {
    use super::*;

    #[test]
    fn total_adds_every_price() {
        let total = Price::total("EUR", &[Price::new(200, "EUR"), Price::new(50, "EUR")]).unwrap();

        assert_eq!(total.cents(), 250);
    }

    #[test]
    fn total_refuses_another_currency() {
        let refused = Price::total("EUR", &[Price::new(200, "USD")]);

        assert_eq!(refused, Err(PriceError::Currency));
    }

    #[test]
    fn a_refusal_says_why() {
        assert_eq!(
            PriceError::Currency.to_string(),
            "two currencies are never added"
        );
    }

    #[test]
    fn spread_counts_each_kind() {
        let prices = [50, 500, 5_000].map(|cents| Price::new(cents, "EUR"));

        assert_eq!(spread(&prices), [1, 1, 1]);
    }
}
