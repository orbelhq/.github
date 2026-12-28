import type { Callable } from "./node.ts";
import { Reading } from "./reading.ts";
import type { Source } from "./source.ts";

interface Limit {
  readonly highest: number;
  readonly unit: string;
  readonly instead: string;
}

const LINES: Limit = {
  highest: 20,
  unit: "lines",
  instead: "Name one of its steps after what it does, and make it a function.",
};

const NESTING: Limit = {
  highest: 2,
  unit: "levels of nesting",
  instead: "Send the abnormal case out first, or name the inner block as a function.",
};

const PATHS: Limit = {
  highest: 10,
  unit: "paths",
  instead: "Use a union of types or a lookup by key, or give each case its own function.",
};

const EFFORT: Limit = {
  highest: 15,
  unit: "points of cognitive complexity",
  instead: "Send the abnormal cases out first, then name each decision as a function.",
};

export function sizeFaults(callable: Callable, source: Source): string[] {
  if (!("body" in callable) || callable.body === null) {
    return [];
  }

  const reading = new Reading(callable.body);

  return [
    ...over(source.linesInside(callable.body), LINES),
    ...over(reading.deepest, NESTING),
    ...over(reading.paths, PATHS),
    ...over(reading.effort, EFFORT),
  ];
}

function over(count: number, { highest, unit, instead }: Limit): string[] {
  return count > highest ? [`has ${count} ${unit}, and the limit is ${highest}. ${instead}`] : [];
}
