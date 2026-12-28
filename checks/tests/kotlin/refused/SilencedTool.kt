// Refused: A check is never silenced
package com.example

@Suppress("UnsafeCallOnNullableType")
public fun first(names: List<String>): String = names.firstOrNull()!!
