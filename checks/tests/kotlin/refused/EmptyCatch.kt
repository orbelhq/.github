// Refused: EmptyCatchBlock
package com.example

public fun open(connect: () -> Unit) {
    try {
        connect()
    } catch (error: IllegalStateException) {
    }
}
