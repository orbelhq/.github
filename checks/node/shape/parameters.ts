import type { Node } from "oxc-parser";
import type { Callable } from "./node.ts";

const LIMIT = 3;
const CREATION_LIMIT = 7;
const WIRING = /(^|[a-z])(routes|listeners|schedules)$/i;

export interface Signature {
  readonly name: string;
  readonly callable: Callable;
  readonly className: string | undefined;
}

export function parameterFaults(signature: Signature): string[] {
  const { params } = signature.callable;
  const count = params.reduce((sum, parameter) => sum + weightOf(parameter), 0);
  const limit = limitOf(signature);

  return count > limit
    ? [
        `has ${count} parameters, and the limit is ${limit}. ` +
          "Name the value that groups those that go together, or split the function by responsibility.",
      ]
    : [];
}

function limitOf({ name, callable, className }: Signature): number {
  if (WIRING.test(name)) {
    return Number.POSITIVE_INFINITY;
  }

  const creates = name === "constructor" || (className !== undefined && returns(callable, className));

  return creates ? CREATION_LIMIT : LIMIT;
}

/** `Order`, or `Promise<Order>`. */
function returns(callable: Callable, className: string): boolean {
  const written = "returnType" in callable ? callable.returnType?.typeAnnotation : undefined;

  return written !== undefined && isNamed(written, className);
}

function isNamed(type: Node, className: string): boolean {
  if (type.type !== "TSTypeReference" || type.typeName.type !== "Identifier") {
    return false;
  }

  const [inside] = type.typeArguments?.params ?? [];

  return (
    type.typeName.name === className ||
    (type.typeName.name === "Promise" && inside !== undefined && isNamed(inside, className))
  );
}

/** An object whose type has no name hides parameters: each of its fields is one. */
function weightOf(parameter: Node): number {
  const target = parameter.type === "AssignmentPattern" ? parameter.left : parameter;
  const annotation = "typeAnnotation" in target ? target.typeAnnotation : undefined;

  if (annotation?.type !== "TSTypeAnnotation" || annotation.typeAnnotation.type !== "TSTypeLiteral") {
    return 1;
  }

  return Math.max(1, annotation.typeAnnotation.members.length);
}
