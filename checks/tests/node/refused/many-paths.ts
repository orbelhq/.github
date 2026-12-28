// Refused: paths, and the limit is 10
export function name(n: number): string {
  if (n === 1 || n === 2 || n === 3 || n === 4 || n === 5) {
    return "low";
  }

  if (n === 6 || n === 7 || n === 8 || n === 9 || n === 10) {
    return "high";
  }

  return "other";
}
