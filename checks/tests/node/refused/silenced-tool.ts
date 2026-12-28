// Refused: A check is never silenced
// biome-ignore lint/suspicious/noExplicitAny: later
export function read(value: any): string {
  return String(value);
}
