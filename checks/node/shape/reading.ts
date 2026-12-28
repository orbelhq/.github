import type { IfStatement, LogicalExpression, Node, SwitchStatement, TryStatement } from "oxc-parser";
import { childrenOf } from "./node.ts";

const READ_ALONE: ReadonlySet<string> = new Set(["FunctionDeclaration", "ClassDeclaration", "ClassExpression"]);
const LOOPS: ReadonlySet<string> = new Set([
  "ForStatement",
  "ForInStatement",
  "ForOfStatement",
  "WhileStatement",
  "DoWhileStatement",
]);

/** What it takes to read a function. */
export class Reading {
  deepest = 0;
  paths = 1;
  effort = 0;
  #level = 0;

  constructor(body: Node) {
    this.#read(body);
  }

  #read(node: Node): void {
    if (READ_ALONE.has(node.type)) {
      return;
    }

    if (LOOPS.has(node.type)) {
      this.#branch(node);
    } else {
      this.#choose(node);
    }
  }

  #choose(node: Node): void {
    switch (node.type) {
      case "IfStatement":
        this.effort += this.#level + 1;
        this.#condition(node);
        break;
      case "SwitchStatement":
        this.#choice(node);
        break;
      case "TryStatement":
        this.#attempt(node);
        break;
      case "LogicalExpression":
        this.#logic(node);
        break;
      case "ConditionalExpression":
        this.#question(node);
        break;
      default:
        this.#inside(node);
    }
  }

  /** A closure keeps the level of what surrounds it, so it cannot hide one more. */
  #inside(node: Node): void {
    for (const child of childrenOf(node)) {
      this.#read(child);
    }
  }

  #deeper(read: () => void): void {
    this.#level += 1;
    this.deepest = Math.max(this.deepest, this.#level);
    read();
    this.#level -= 1;
  }

  /** Two answers on one line are a path, not a level. */
  #question(node: Node): void {
    this.paths += 1;
    this.effort += this.#level + 1;
    this.#inside(node);
  }

  #branch(node: Node): void {
    this.paths += 1;
    this.effort += this.#level + 1;
    this.#deeper(() => this.#inside(node));
  }

  /** An `else if` stays at the level of the first `if`. */
  #condition({ test, consequent, alternate }: IfStatement): void {
    this.paths += 1;
    this.#read(test);
    this.#deeper(() => this.#read(consequent));

    if (alternate === null) {
      return;
    }

    this.effort += 1;

    if (alternate.type === "IfStatement") {
      this.#condition(alternate);
    } else {
      this.#deeper(() => this.#read(alternate));
    }
  }

  #choice(node: SwitchStatement): void {
    this.paths += node.cases.filter((one) => one.test !== null).length;
    this.effort += this.#level + 1;
    this.#deeper(() => this.#inside(node));
  }

  #attempt({ block, handler, finalizer }: TryStatement): void {
    this.#deeper(() => this.#read(block));

    if (handler !== null) {
      this.#branch(handler);
    }

    if (finalizer !== null) {
      this.#deeper(() => this.#read(finalizer));
    }
  }

  /** `a && b && c` reads as one condition: only a change of operator is an effort. */
  #logic(node: LogicalExpression): void {
    const continues = node.left.type === "LogicalExpression" && node.left.operator === node.operator;

    this.paths += 1;
    this.effort += continues || node.operator === "??" ? 0 : 1;
    this.#inside(node);
  }
}
