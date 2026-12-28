// Refused: noUnsafeTypeAssertion
export function price(text: string): { readonly cents: number } {
  return JSON.parse(text) as { readonly cents: number };
}
