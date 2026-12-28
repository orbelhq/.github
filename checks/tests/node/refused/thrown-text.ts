// Refused: useThrowOnlyError
export function stop(): never {
  throw "The database is away.";
}
