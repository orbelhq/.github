// Refused: A test runs or does not exist
import { test } from "node:test";

test.skip("adds", () => {
  throw new Error("Not written.");
});
