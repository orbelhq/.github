import type { Node } from "oxc-parser";

const BLANK_OR_COMMENT = /^\s*($|\/\/|\/\*|\*)/;

/** The text of a file, whose blank lines and comments are not counted. */
export class Source {
  readonly #lines: string[];

  constructor(text: string) {
    this.#lines = text.split("\n");
  }

  lineOf(node: Node): number {
    return this.#lineAt(node.start);
  }

  /** The lines between the first and the last one. */
  linesInside(node: Node): number {
    return countCode(this.#lines.slice(this.#lineAt(node.start), this.#lineAt(node.end) - 1));
  }

  lines(): number {
    return countCode(this.#lines);
  }

  #lineAt(offset: number): number {
    let end = 0;

    return (
      1 +
      this.#lines.findIndex((line) => {
        end += line.length + 1;

        return offset < end;
      })
    );
  }
}

function countCode(lines: string[]): number {
  return lines.filter((line) => !BLANK_OR_COMMENT.test(line)).length;
}
