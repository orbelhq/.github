use syn::{Block, GenericArgument, PathArguments, ReturnType, Signature, Type};

use crate::reading::read;

const PARAMETER_LIMIT: usize = 3;
const CREATION_LIMIT: usize = 7;

struct Limit {
    highest: usize,
    what: &'static str,
    instead: &'static str,
}

const LINES: Limit = Limit {
    highest: 30,
    what: "lines",
    instead: "Name one of its steps after what it does, and make it a function.",
};

const NESTING: Limit = Limit {
    highest: 2,
    what: "levels of nesting",
    instead: "Send the abnormal case out first, or name the inner block as a function.",
};

const PATHS: Limit = Limit {
    highest: 10,
    what: "paths",
    instead: "Use an enum or a trait, or give each case its own function.",
};

const EFFORT: Limit = Limit {
    highest: 15,
    what: "points of cognitive complexity",
    instead: "Send the abnormal cases out first, then name each decision as a function.",
};

pub(crate) struct Function<'tree> {
    pub(crate) signature: &'tree Signature,
    pub(crate) block: &'tree Block,
}

impl Function<'_> {
    pub(crate) fn faults(&self, lines: usize) -> Vec<String> {
        let reading = read(self.block);
        let found = [
            (lines, LINES),
            (reading.deepest, NESTING),
            (reading.paths, PATHS),
            (reading.effort, EFFORT),
        ];

        found
            .iter()
            .filter(|(count, limit)| *count > limit.highest)
            .map(|(count, limit)| self.fault(*count, limit))
            .chain(too_many_parameters(self.signature))
            .collect()
    }

    fn fault(&self, count: usize, limit: &Limit) -> String {
        let Limit {
            highest,
            what,
            instead,
        } = limit;

        fault(
            self.signature,
            &format!("has {count} {what}, and the limit is {highest}. {instead}"),
        )
    }
}

pub(crate) fn too_many_parameters(signature: &Signature) -> Option<String> {
    let count = signature.inputs.len() - usize::from(signature.receiver().is_some());
    let limit = parameter_limit(signature);

    (count > limit).then(|| {
        fault(
            signature,
            &format!(
                "has {count} parameters, and the limit is {limit}. Name the value that groups \
                 those that go together, or split the function by responsibility. \
                 Never hide them in a tuple.",
            ),
        )
    })
}

fn fault(signature: &Signature, text: &str) -> String {
    format!(
        "{}: `{}` {text}",
        signature.ident.span().start().line,
        signature.ident
    )
}

fn parameter_limit(signature: &Signature) -> usize {
    if ["routes", "listeners", "schedules"]
        .iter()
        .any(|name| signature.ident == name)
    {
        return usize::MAX;
    }

    let creates = matches!(&signature.output, ReturnType::Type(_, returned) if is_self(returned));

    if creates && signature.receiver().is_none() {
        CREATION_LIMIT
    } else {
        PARAMETER_LIMIT
    }
}

/// `Self`, or `Self` inside a `Result` or an `Option`.
fn is_self(returned: &Type) -> bool {
    let Type::Path(path) = returned else {
        return false;
    };

    let Some(last) = path.path.segments.last() else {
        return false;
    };

    match &last.arguments {
        PathArguments::AngleBracketed(inside) => {
            matches!(inside.args.first(), Some(GenericArgument::Type(first)) if is_self(first))
        }
        _ => last.ident == "Self",
    }
}
