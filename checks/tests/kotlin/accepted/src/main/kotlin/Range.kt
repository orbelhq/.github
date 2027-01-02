package com.example

public enum class Range { CHEAP, USUAL, EXPENSIVE }

public fun rangeOf(price: Price): Range = when {
    price.cents < 100 -> Range.CHEAP
    price.cents < 1000 -> Range.USUAL
    else -> Range.EXPENSIVE
}
