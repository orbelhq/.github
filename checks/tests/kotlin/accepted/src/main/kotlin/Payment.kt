package com.example

public sealed interface Payment {
    public data class Paid(val price: Price) : Payment

    public data object Refused : Payment
}

public fun paid(payment: Payment): Price? = when (payment) {
    is Payment.Paid -> payment.price
    Payment.Refused -> null
}
