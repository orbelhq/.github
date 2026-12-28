import { type Node, visitorKeys } from "oxc-parser";

export type Callable = Extract<Node, { params: unknown[] }>;

export function childrenOf(node: Node): Node[] {
  const keys = visitorKeys[node.type] ?? [];

  return keys.flatMap((key) => nodesIn(Reflect.get(node, key)));
}

export function isCallable(node: Node): node is Callable {
  return "params" in node && Array.isArray(node.params) && node.type !== "TSTypeParameterInstantiation";
}

function nodesIn(value: unknown): Node[] {
  const values: unknown[] = Array.isArray(value) ? value : [value];

  return values.filter(isNode);
}

function isNode(value: unknown): value is Node {
  return typeof value === "object" && value !== null && "type" in value;
}
