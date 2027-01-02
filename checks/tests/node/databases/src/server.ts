import { createConnection } from "mysql2/promise";
import { Client } from "pg";

export class WrongAddress extends Error {
  override readonly name = "WrongAddress";
}

/** Runs one statement on the server at this address. */
export async function runOn(address: string, sql: string): Promise<void> {
  switch (new URL(address).protocol) {
    case "mysql:":
      return runOnMySql(address, sql);
    case "postgresql:":
      return runOnPostgreSql(address, sql);
    default:
      throw new WrongAddress("This is not the address of a server.");
  }
}

async function runOnMySql(address: string, sql: string): Promise<void> {
  const connection = await createConnection(address);

  try {
    await connection.query(sql);
  } finally {
    await connection.end();
  }
}

async function runOnPostgreSql(address: string, sql: string): Promise<void> {
  const client = new Client(address);
  await client.connect();

  try {
    await client.query(sql);
  } finally {
    await client.end();
  }
}
