package com.orbelhq.checks

import dev.detekt.api.RuleName
import dev.detekt.api.RuleSet
import dev.detekt.api.RuleSetId
import dev.detekt.api.RuleSetProvider

/** What detekt cannot tell: a function that creates a value, the length of a file, and its classes. */
class OrbelRules : RuleSetProvider {
    override val ruleSetId = RuleSetId("orbel")

    override fun instance(): RuleSet =
        RuleSet(
            ruleSetId,
            mapOf(
                RuleName("TooManyParameters") to ::TooManyParameters,
                RuleName("LongFile") to ::LongFile,
                RuleName("OneClassPerFile") to ::OneClassPerFile,
            ),
        )
}
