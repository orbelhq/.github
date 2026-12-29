import assert from "node:assert/strict";
import { test } from "node:test";
import { Price, PriceError, spread } from "../src/index.ts";

test("adds every price", () => {
  const total = Price.total("EUR", [
    new Price(200, "EUR"),
    new Price(50, "EUR"),
  ]);

  assert.equal(total.cents, 250);
});

test("refuses to add another currency", () => {
  assert.throws(() => Price.total("USD", [new Price(200, "EUR")]), PriceError);
});

test("refuses a negative price", () => {
  assert.throws(() => new Price(-1, "EUR"), PriceError);
});

test("counts the prices on both sides of a limit", () => {
  const prices = [99, 100, 999, 1000].map((cents) => new Price(cents, "EUR"));

  assert.deepEqual(spread(prices), { cheap: 1, usual: 2, expensive: 1 });
});
