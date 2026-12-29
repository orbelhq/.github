// Refused: has 8 parameters, and the limit is 7
export class Parcel {
  readonly weight: number;

  constructor(
    a: number,
    b: number,
    c: number,
    d: number,
    e: number,
    f: number,
    g: number,
    h: number,
  ) {
    this.weight = a + b + c + d + e + f + g + h;
  }
}
