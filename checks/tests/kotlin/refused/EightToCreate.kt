// Refused: `Parcel` has 8 parameters, and the limit is 7
package com.example

public class Parcel(
    a: Int,
    b: Int,
    c: Int,
    d: Int,
    e: Int,
    f: Int,
    g: Int,
    h: Int,
) {
    public val weight: Int = a + b + c + d + e + f + g + h
}
