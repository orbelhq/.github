// Refused: Clone found
package com.example

public data class Cost(
    val cents: Long,
    val currency: String,
) {
    init {
        require(cents >= 0) { "A cost is never negative." }
    }
}

public fun sum(
    currency: String,
    costs: List<Cost>,
): Cost {
    var cents = 0L

    for (cost in costs) {
        require(cost.currency == currency) { "Two currencies are never added." }
        cents = Math.addExact(cents, cost.cents)
    }

    return Cost(cents, currency)
}
