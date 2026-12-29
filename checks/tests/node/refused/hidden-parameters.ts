// Refused: has 4 parameters, and the limit is 3
export function sum({
  a,
  b,
  c,
  d,
}: {
  a: number;
  b: number;
  c: number;
  d: number;
}): number {
  return a + b + c + d;
}
