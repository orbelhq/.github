// Refused: noEmptyBlockStatements
export function open(connect: () => void): void {
  try {
    connect();
  } catch {}
}
