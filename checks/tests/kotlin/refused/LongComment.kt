// Refused: This comment is longer than two lines
package com.example

/**
 * The amount is kept in cents, because a number with a point loses some of them in a long addition,
 * which the customer would then see on an invoice, and which the accounting would refuse at the end
 * of the month, when nobody remembers how it was calculated.
 */
public fun longComment(amount: Int): Int = amount
