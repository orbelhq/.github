use syn::visit::{self, Visit};
use syn::{
    BinOp, Block, Expr, ExprBinary, ExprForLoop, ExprIf, ExprLoop, ExprMatch, ExprWhile, ItemFn,
};

/// What it takes to read a function.
pub(crate) struct Reading {
    pub(crate) deepest: usize,
    pub(crate) paths: usize,
    pub(crate) effort: usize,
    level: usize,
}

pub(crate) fn read(block: &Block) -> Reading {
    let mut reading = Reading {
        deepest: 0,
        paths: 1,
        effort: 0,
        level: 0,
    };
    reading.visit_block(block);

    reading
}

impl Reading {
    /// A closure keeps the level of what surrounds it, so it cannot hide one more.
    fn deeper(&mut self, inside: impl FnOnce(&mut Self)) {
        self.effort += self.level + 1;
        self.within(inside);
    }

    fn within(&mut self, inside: impl FnOnce(&mut Self)) {
        self.level += 1;
        self.deepest = self.deepest.max(self.level);
        inside(self);
        self.level -= 1;
    }

    /// An `else if` stays at the level of the first `if`.
    fn condition(&mut self, node: &ExprIf) {
        self.paths += 1;
        self.visit_expr(&node.cond);
        self.within(|reading| reading.visit_block(&node.then_branch));

        let Some((_, branch)) = &node.else_branch else {
            return;
        };

        self.effort += 1;

        if let Expr::If(next) = &**branch {
            self.condition(next);
        } else {
            self.within(|reading| reading.visit_expr(branch));
        }
    }
}

impl<'tree> Visit<'tree> for Reading {
    /// A function inside another one is read on its own.
    fn visit_item_fn(&mut self, _: &'tree ItemFn) {}

    fn visit_expr_if(&mut self, node: &'tree ExprIf) {
        self.effort += self.level + 1;
        self.condition(node);
    }

    fn visit_expr_match(&mut self, node: &'tree ExprMatch) {
        self.paths += node.arms.len().saturating_sub(1);
        self.deeper(|reading| visit::visit_expr_match(reading, node));
    }

    fn visit_expr_for_loop(&mut self, node: &'tree ExprForLoop) {
        self.paths += 1;
        self.deeper(|reading| visit::visit_expr_for_loop(reading, node));
    }

    fn visit_expr_while(&mut self, node: &'tree ExprWhile) {
        self.paths += 1;
        self.deeper(|reading| visit::visit_expr_while(reading, node));
    }

    fn visit_expr_loop(&mut self, node: &'tree ExprLoop) {
        self.deeper(|reading| visit::visit_expr_loop(reading, node));
    }

    fn visit_expr_binary(&mut self, node: &'tree ExprBinary) {
        if matches!(node.op, BinOp::And(_) | BinOp::Or(_)) {
            self.paths += 1;
            self.effort += usize::from(!continues(node));
        }

        visit::visit_expr_binary(self, node);
    }
}

/// `a && b && c` reads as one condition: only a change of operator is an effort.
fn continues(node: &ExprBinary) -> bool {
    matches!(
        (&*node.left, node.op),
        (
            Expr::Binary(ExprBinary {
                op: BinOp::And(_),
                ..
            }),
            BinOp::And(_)
        ) | (
            Expr::Binary(ExprBinary {
                op: BinOp::Or(_),
                ..
            }),
            BinOp::Or(_)
        )
    )
}
