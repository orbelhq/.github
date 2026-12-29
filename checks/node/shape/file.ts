import { type Node, parseSync } from "oxc-parser";
import { type Callable, childrenOf, isCallable } from "./node.ts";
import { parameterFaults, type Signature } from "./parameters.ts";
import { sizeFaults } from "./size.ts";
import { Source } from "./source.ts";

const LINE_LIMIT = 200;

/** Where a node is: what gives it a name, and what surrounds it. */
interface Place {
  readonly name: string;
  readonly className: string | undefined;
  readonly isInFunction: boolean;
}

export function faultsOf(path: string, text: string): string[] {
  const { program, errors } = parseSync(path, text);

  if (errors.length > 0) {
    return errors.map((error) => `${path}: ${error.message}`);
  }

  const source = new Source(text);
  const count = source.lines();
  const faults = faultsUnder(program, { name: "this function", className: undefined, isInFunction: false }, source);

  if (count > LINE_LIMIT) {
    faults.unshift(
      `1: this file has ${count} lines, and the limit is ${LINE_LIMIT}. ` +
        "It has two reasons to change: give the second one its own module.",
    );
  }

  return faults.map((fault) => `${path}:${fault}`);
}

function faultsUnder(node: Node, place: Place, source: Source): string[] {
  const here = isCallable(node) ? faultsAt(node, place, source) : [];
  const inside = placeInside(node, place);

  return [...here, ...childrenOf(node).flatMap((child) => faultsUnder(child, inside, source))];
}

function faultsAt(callable: Callable, place: Place, source: Source): string[] {
  const signature: Signature = { ...place, name: nameOf(callable) ?? place.name, callable };
  const isClosure = place.isInFunction && callable.type !== "FunctionDeclaration";
  const sizes = isClosure ? [] : sizeFaults(callable, source);

  return [...parameterFaults(signature), ...sizes].map(
    (fault) => `${source.lineOf(callable)}: \`${signature.name}\` ${fault}`,
  );
}

function placeInside(node: Node, place: Place): Place {
  if (node.type === "ClassDeclaration" || node.type === "ClassExpression") {
    return { name: place.name, className: node.id?.name, isInFunction: false };
  }

  return {
    ...place,
    name: nameOf(node) ?? place.name,
    isInFunction: place.isInFunction || isCallable(node),
  };
}

function nameOf(node: Node): string | undefined {
  if ("id" in node && node.id?.type === "Identifier") {
    return node.id.name;
  }

  if ("key" in node && (node.key.type === "Identifier" || node.key.type === "PrivateIdentifier")) {
    return node.key.name;
  }

  return undefined;
}
