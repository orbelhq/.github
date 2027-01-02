package com.orbelhq.checks

import dev.detekt.api.Config
import dev.detekt.api.Entity
import dev.detekt.api.Finding
import dev.detekt.api.Rule
import org.jetbrains.kotlin.psi.KtClassOrObject
import org.jetbrains.kotlin.psi.KtFile

class OneClassPerFile(
    config: Config,
) : Rule(config, "A file has one class, and its name.") {
    override fun visitKtFile(file: KtFile) {
        file.declarations.filterIsInstance<KtClassOrObject>().drop(1).forEach {
            report(
                Finding(
                    Entity.atName(it),
                    "`${it.name}` is not the first class of this file: give it its own file. The cases of a sealed " +
                        "interface go inside it.",
                ),
            )
        }
    }
}
