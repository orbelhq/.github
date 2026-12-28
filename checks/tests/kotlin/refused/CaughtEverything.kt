// Refused: TooGenericExceptionCaught
package com.example

public fun isOpen(connect: () -> Unit): Boolean =
    try {
        connect()
        true
    } catch (error: Exception) {
        throw IllegalStateException("The database is away.", error)
    }
