// Refused: points of cognitive complexity
export function read(rows: readonly number[]): number {
  let n = 0;

  for (const x of rows) {
    if ((x > 1 && x < 5) || x === 9) {
      n += 1;
    } else if (x > 20) {
      n += 2;
    } else {
      n += 3;
    }
  }

  for (const x of rows) {
    if ((x > 1 && x < 5) || x === 9) {
      n += 1;
    } else {
      n += 2;
    }
  }

  return (n > 5 && n < 9) || n === 4 ? n + 1 : n;
}
