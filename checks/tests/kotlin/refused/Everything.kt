// Refused: WildcardImport
package com.example

import java.time.*

public fun today(clock: Clock): LocalDate = LocalDate.now(clock)
