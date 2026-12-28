// Refused: noFloatingPromises
async function save(): Promise<void> {
  await Promise.reject(new Error("The database is away."));
}

export function close(): void {
  save();
}
