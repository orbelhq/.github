// Refused: is nested too deeply
package com.example

public fun sum(rows: List<List<Int>>): Int {
    var total = 0

    for (row in rows) {
        val add = {
            for (cell in row) {
                if (cell > 0) {
                    total += cell
                }
            }
        }

        add()
    }

    return total
}
