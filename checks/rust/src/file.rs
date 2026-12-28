use std::io::{Error, ErrorKind};
use std::path::Path;

use proc_macro2::Span;
use syn::spanned::Spanned;
use syn::visit::{self, Visit};
use syn::{ExprClosure, ImplItemFn, Item, ItemFn, TraitItemFn};

use crate::function::{Function, too_many_parameters};

const LINE_LIMIT: usize = 200;

pub(crate) fn faults(path: &Path, text: &str) -> Result<Vec<String>, Error> {
    let tree = syn::parse_file(text).map_err(|error| Error::new(ErrorKind::InvalidData, error))?;
    let lines: Vec<&str> = text.lines().collect();
    let tests: usize = tree
        .items
        .iter()
        .filter(|item| is_tests(item))
        .map(|item| count(&lines, item.span()))
        .sum();
    let code = lines.iter().filter(|line| is_code(line)).count() - tests;

    let mut inspection = Inspection {
        lines,
        faults: Vec::new(),
    };

    if code.max(tests) > LINE_LIMIT {
        inspection.faults.push(format!(
            "1: this file has {} lines, and the limit is {LINE_LIMIT}. It has two reasons to change: give the second \
             one its own module.",
            code.max(tests),
        ));
    }

    inspection.visit_file(&tree);

    Ok(inspection
        .faults
        .iter()
        .map(|fault| format!("{}:{fault}", path.display()))
        .collect())
}

/// Counts the lines between the first and the last one, without those that are blank or only a comment.
fn count(lines: &[&str], span: Span) -> usize {
    let inside = span.start().line..span.end().line.saturating_sub(1);

    lines
        .get(inside)
        .unwrap_or_default()
        .iter()
        .filter(|line| is_code(line))
        .count()
}

fn is_code(line: &str) -> bool {
    let line = line.trim();

    !line.is_empty() && !line.starts_with("//")
}

/// Rust wants the unit tests in the file that they check, so they have their own count.
fn is_tests(item: &Item) -> bool {
    matches!(item, Item::Mod(module) if module.ident == "tests")
}

struct Inspection<'text> {
    lines: Vec<&'text str>,
    faults: Vec<String>,
}

impl Inspection<'_> {
    fn inspect(&mut self, function: &Function<'_>) {
        let lines = count(&self.lines, function.block.span());

        self.faults.extend(function.faults(lines));
    }
}

impl<'tree> Visit<'tree> for Inspection<'_> {
    fn visit_item_fn(&mut self, item: &'tree ItemFn) {
        self.inspect(&Function {
            signature: &item.sig,
            block: &item.block,
        });
        visit::visit_item_fn(self, item);
    }

    fn visit_impl_item_fn(&mut self, item: &'tree ImplItemFn) {
        self.inspect(&Function {
            signature: &item.sig,
            block: &item.block,
        });
        visit::visit_impl_item_fn(self, item);
    }

    fn visit_trait_item_fn(&mut self, item: &'tree TraitItemFn) {
        match &item.default {
            Some(block) => self.inspect(&Function {
                signature: &item.sig,
                block,
            }),
            None => self.faults.extend(too_many_parameters(&item.sig)),
        }

        visit::visit_trait_item_fn(self, item);
    }

    fn visit_expr_closure(&mut self, closure: &'tree ExprClosure) {
        if closure.inputs.len() > 3 {
            let line = closure.span().start().line;

            self.faults.push(format!(
                "{line}: this closure has {} parameters: make it a function.",
                closure.inputs.len()
            ));
        }

        visit::visit_expr_closure(self, closure);
    }
}
