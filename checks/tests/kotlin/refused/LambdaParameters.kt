// Refused: `this lambda` has 4 parameters
package com.example

public val sum: (Int, Int, Int, Int) -> Int = { a, b, c, d -> a + b + c + d }
