package com.example

import kotlin.test.Test
import kotlin.test.assertEquals
import kotlin.test.assertNull

class PaymentTest {
    @Test
    fun `tells the price that was paid`() {
        assertEquals(Price(50, "EUR"), paid(Payment.Paid(Price(50, "EUR"))))
    }

    @Test
    fun `tells no price after a refusal`() {
        assertNull(paid(Payment.Refused))
    }
}
