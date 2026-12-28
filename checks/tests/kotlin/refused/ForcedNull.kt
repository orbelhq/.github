// Refused: UnsafeCallOnNullableType
package com.example

public fun first(names: List<String>): String = names.firstOrNull()!!
