import assert from "node:assert/strict";
import { test } from "node:test";
import { runOn, WrongAddress } from "../src/index.ts";

const [, ...SERVERS] = (process.env["DATABASES"] ?? "").split(" ");

for (const [position, scheme] of ["mysql", "postgresql"].entries()) {
  test(`lets the tests create a database in ${scheme}`, async () => {
    const address = SERVERS[position] ?? "";
    assert.ok(address.startsWith(`${scheme}://`));

    await runOn(address, "CREATE DATABASE created");
    const created = address.replace("/orbel", "/created");
    await runOn(created, "CREATE TABLE prices (amount INTEGER)");
    await runOn(address, "DROP DATABASE created");
  });
}

test("refuses an address without a server", async () => {
  await assert.rejects(runOn("sqlite:", "SELECT 1"), WrongAddress);
});
