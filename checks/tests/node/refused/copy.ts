// Refused: Clone found
export class CostError extends Error {
  override readonly name = "CostError";
}

/** An amount in the smallest unit of its currency, such as cents. */
export class Cost {
  readonly cents: number;
  readonly currency: string;

  constructor(cents: number, currency: string) {
    if (!Number.isSafeInteger(cents) || cents < 0) {
      throw new CostError("A cost is a whole number of cents, never negative.");
    }

    this.cents = cents;
    this.currency = currency;
  }

  static total(currency: string, costs: readonly Cost[]): Cost {
    let cents = 0;

    for (const cost of costs) {
      if (cost.currency !== currency) {
        throw new CostError("Two currencies are never added.");
      }

      cents += cost.cents;
    }

    return new Cost(cents, currency);
  }
}

export function spread(
  costs: readonly Cost[],
): Record<"cheap" | "usual" | "expensive", number> {
  const count = { cheap: 0, usual: 0, expensive: 0 };

  for (const { cents } of costs) {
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
