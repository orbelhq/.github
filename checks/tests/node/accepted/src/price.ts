export class PriceError extends Error {
  override readonly name = "PriceError";
}

/** An amount in the smallest unit of its currency, such as cents. */
export class Price {
  readonly cents: number;
  readonly currency: string;

  constructor(cents: number, currency: string) {
    if (!Number.isSafeInteger(cents) || cents < 0) {
      throw new PriceError(
        "A price is a whole number of cents, never negative.",
      );
    }

    this.cents = cents;
    this.currency = currency;
  }

  static total(currency: string, prices: readonly Price[]): Price {
    let cents = 0;

    for (const price of prices) {
      if (price.currency !== currency) {
        throw new PriceError("Two currencies are never added.");
      }

      cents += price.cents;
    }

    return new Price(cents, currency);
  }
}

export function spread(
  prices: readonly Price[],
): Record<"cheap" | "usual" | "expensive", number> {
  const count = { cheap: 0, usual: 0, expensive: 0 };

  for (const { cents } of prices) {
    if (cents < 100) {
      count.cheap += 1;
    } else if (cents < 1000) {
      count.usual += 1;
    } else {
      count.expensive += 1;
    }
  }

  return count;
}
