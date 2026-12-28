// Refused: is declared but its value is never read
export const limit = 3;

function forgotten(): number {
  return limit;
}
