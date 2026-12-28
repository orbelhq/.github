// Refused: has 3 levels of nesting
export function sum(rows: readonly (readonly number[])[]): number {
  let total = 0;

  for (const row of rows) {
    const add = (): void => {
      for (const cell of row) {
        if (cell > 0) {
          total += cell;
        }
      }
    };

    add();
  }

  return total;
}
