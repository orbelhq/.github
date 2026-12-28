// Refused: `sum` has 4 parameters, and the limit is 3
package com.example

context(a: Int, b: Int)
public fun sum(
    c: Int,
    d: Int,
): Int = a + b + c + d
