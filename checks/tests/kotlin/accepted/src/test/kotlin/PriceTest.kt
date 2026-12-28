package com.example

import kotlin.test.Test
import kotlin.test.assertEquals
import kotlin.test.assertFailsWith

class PriceTest {
    @Test
    fun `adds every price`() {
        assertEquals(Price(250, "EUR"), total("EUR", listOf(Price(200, "EUR"), Price(50, "EUR"))))
    }

    @Test
    fun `refuses to add another currency`() {
        assertFailsWith<IllegalArgumentException> { total("USD", listOf(Price(200, "EUR"))) }
    }

    @Test
    fun `tells the range on both sides of a limit`() {
        val ranges = listOf(99L, 100L, 999L, 1000L).map { rangeOf(Price(it, "EUR")) }

        assertEquals(listOf(Range.CHEAP, Range.USUAL, Range.USUAL, Range.EXPENSIVE), ranges)
    }
}
