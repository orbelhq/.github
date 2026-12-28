package com.example

/** An amount in the smallest unit of its currency, such as cents. */
public data class Price(
    val cents: Long,
    val currency: String,
) {
    init {
        require(cents >= 0) { "A price is never negative." }
    }
}

public enum class Range { CHEAP, USUAL, EXPENSIVE }

public fun total(
    currency: String,
    prices: List<Price>,
): Price {
    var cents = 0L

    for (price in prices) {
        require(price.currency == currency) { "Two currencies are never added." }
        cents = Math.addExact(cents, price.cents)
    }

    return Price(cents, currency)
}

public fun rangeOf(price: Price): Range =
    when {
        price.cents < 100 -> Range.CHEAP
        price.cents < 1000 -> Range.USUAL
        else -> Range.EXPENSIVE
    }
