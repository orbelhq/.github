package com.example

/** An amount in the smallest unit of its currency, such as cents. */
public data class Price(val cents: Long, val currency: String) {
    init {
        require(cents >= 0) { "A price is never negative." }
    }
}

public fun total(currency: String, prices: List<Price>): Price {
    var cents = 0L

    for (price in prices) {
        require(price.currency == currency) { "Two currencies are never added." }
        cents = Math.addExact(cents, price.cents)
    }

    return Price(cents, currency)
}
