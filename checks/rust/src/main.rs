//! Refuses the Rust functions and files that go over a limit, and says what to do instead.
//!
//! Clippy cannot tell a function that creates a value, does not count the paths,
//! and has its own cognitive complexity.

mod file;
mod function;
mod reading;

use std::io::{Error, Write, stdout};
use std::path::{Path, PathBuf};
use std::process::ExitCode;
use std::{env, fs};

fn main() -> Result<ExitCode, Error> {
    let mut faults = Vec::new();

    for root in env::args().skip(1) {
        for path in rust_files(Path::new(&root))? {
            faults.extend(file::faults(&path, &fs::read_to_string(&path)?)?);
        }
    }

    for fault in &faults {
        writeln!(stdout(), "{fault}")?;
    }

    Ok(ExitCode::from(u8::from(!faults.is_empty())))
}

fn rust_files(folder: &Path) -> Result<Vec<PathBuf>, Error> {
    let mut found = Vec::new();

    for entry in fs::read_dir(folder)? {
        let path = entry?.path();

        if path.is_dir() && !is_generated(&path) {
            found.extend(rust_files(&path)?);
        } else if path.extension().is_some_and(|extension| extension == "rs") {
            found.push(path);
        }
    }

    found.sort();

    Ok(found)
}

fn is_generated(folder: &Path) -> bool {
    folder.file_name().is_some_and(|name| {
        let name = name.to_string_lossy();

        name == "target" || name.starts_with('.')
    })
}
