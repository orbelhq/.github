package com.orbelhq.checks

import dev.detekt.api.Config
import dev.detekt.api.Entity
import dev.detekt.api.Finding
import dev.detekt.api.Rule
import org.jetbrains.kotlin.lexer.KtTokens
import org.jetbrains.kotlin.psi.KtConstructor
import org.jetbrains.kotlin.psi.KtFunction
import org.jetbrains.kotlin.psi.KtFunctionLiteral
import org.jetbrains.kotlin.psi.KtLambdaExpression
import org.jetbrains.kotlin.psi.KtNamedFunction
import org.jetbrains.kotlin.psi.KtPrimaryConstructor
import org.jetbrains.kotlin.psi.KtSecondaryConstructor
import org.jetbrains.kotlin.psi.psiUtil.containingClass

private const val PARAMETER_LIMIT = 3
private const val CREATION_LIMIT = 7
private val wiring = Regex("(.*[a-z])?(routes|listeners|schedules)", RegexOption.IGNORE_CASE)

class TooManyParameters(
    config: Config,
) : Rule(config, "Parameters that go together are a value that has a name.") {
    override fun visitNamedFunction(function: KtNamedFunction) {
        super.visitNamedFunction(function)

        // The one that it overrides is already checked, or belongs to a library.
        if (function.hasModifier(KtTokens.OVERRIDE_KEYWORD) || wiring.matches(function.name.orEmpty())) {
            return
        }

        check(function, if (function.creates()) CREATION_LIMIT else PARAMETER_LIMIT)
    }

    override fun visitPrimaryConstructor(constructor: KtPrimaryConstructor) {
        super.visitPrimaryConstructor(constructor)
        checkConstructor(constructor)
    }

    override fun visitSecondaryConstructor(constructor: KtSecondaryConstructor) {
        super.visitSecondaryConstructor(constructor)
        checkConstructor(constructor)
    }

    override fun visitLambdaExpression(lambda: KtLambdaExpression) {
        super.visitLambdaExpression(lambda)
        check(lambda.functionLiteral, PARAMETER_LIMIT)
    }

    private fun checkConstructor(constructor: KtConstructor<*>) {
        if (constructor.containingClass()?.isData() != true) {
            check(constructor, CREATION_LIMIT)
        }
    }

    private fun check(
        function: KtFunction,
        limit: Int,
    ) {
        val count = function.valueParameters.size + function.contextParameters.size
        val name = if (function is KtFunctionLiteral) "this lambda" else function.name

        if (count > limit) {
            report(
                Finding(
                    Entity.from(function),
                    "`$name` has $count parameters, and the limit is $limit. Name the " +
                        "value that groups those that go together, or split the function by responsibility.",
                ),
            )
        }
    }
}

/** A function of the companion object that returns its class, such as `Order.place(…)`. */
private fun KtNamedFunction.creates(): Boolean {
    val created = containingClass()?.name ?: return false

    return typeReference?.text?.removeSuffix("?") == created
}
