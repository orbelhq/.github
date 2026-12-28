package com.orbelhq.checks

import dev.detekt.api.Config
import dev.detekt.api.Entity
import dev.detekt.api.Finding
import dev.detekt.api.Rule
import org.jetbrains.kotlin.psi.KtFile

private const val LINE_LIMIT = 200
private val blankOrComment = Regex("""\s*($|//|/\*|\*).*""")

class LongFile(
    config: Config,
) : Rule(config, "A long file has two reasons to change.") {
    override fun visitKtFile(file: KtFile) {
        val count = file.text.lines().count { !blankOrComment.matches(it) }

        if (count > LINE_LIMIT) {
            report(
                Finding(
                    Entity.atPackageOrFirstDecl(file),
                    "This file has $count lines, and the limit is $LINE_LIMIT. It has two reasons to change: give " +
                        "the second one its own file.",
                ),
            )
        }
    }
}
