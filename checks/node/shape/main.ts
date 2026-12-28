// Refuses the functions and files that go over a limit, and says what to do instead. Biome does not count the paths,
// cannot tell a function that creates a value, and forgets the level that surrounds a closure.
import { globSync, readFileSync } from "node:fs";
import { faultsOf } from "./file.ts";

const exclude = ["**/node_modules/**", "**/dist/**", "**/*.d.ts"];
const faults = globSync("**/*.ts", { exclude })
  .sort()
  .flatMap((path) => faultsOf(path, readFileSync(path, "utf8")));

for (const fault of faults) {
  process.stdout.write(`${fault}\n`);
}

process.exitCode = faults.length > 0 ? 1 : 0;
