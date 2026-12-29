# Reads each block of comments with the first line of code that follows it.

function forget() { prose = 0; words = ""; closed = 0; start = 0 }

function refuse(reason) { printf "%s:%d: %s\n", file, start, reason }

function read_prose(text) {
    # Tags, the sections of a Rust documentation and its examples have their own form.
    if (text ~ /^(@|# |```)/) closed = 1
    if (closed || text !~ /[[:alnum:]]/) return
    if (!prose++) start = FNR
    words = words " " text
}

function split_names(text) {
    while (match(text, /[a-z0-9][A-Z]/)) text = substr(text, 1, RSTART) " " substr(text, RSTART + 1)
    text = tolower(text)
    gsub(/[^a-z0-9]+/, " ", text)
    return text
}

function repeats(comment, code,    known, said, count, i, word) {
    count = split(split_names(code), said, " ")
    for (i = 1; i <= count; i++) known[singular(said[i])]

    count = split(split_names(comment), said, " ")
    for (i = 1; i <= count; i++) {
        word = singular(said[i])
        if (!(word in known) && !(word in empty)) return 0
    }
    return 1
}

function singular(word) { sub(/s$/, "", word); return word }

function judge(code) {
    if (prose > 2) refuse("This comment is longer than two lines. Keep the reason, in one short sentence, or find a better name.")
    if (prose && repeats(words, code)) refuse("This comment repeats the code. Delete it.")
    forget()
}

BEGIN {
    count = split("a an the of this that i it to for and or in on with from by are be return get set", list, " ")
    for (i = 1; i <= count; i++) empty[list[i]]
}

FNR == 1 { if (prose) judge(""); forget(); inside = 0; file = FILENAME }

{ line = $0; sub(/^[[:space:]]+/, "", line); sub(/[[:space:]]+$/, "", line) }

!inside && line ~ /^\/\*/ { inside = 1; closed = 0; sub(/^\/\*+/, "", line) }

inside {
    if (line ~ /\*\/$/) { inside = 0; sub(/\*+\/$/, "", line) }
    sub(/^\*?[[:space:]]*/, "", line)
    read_prose(line)
    next
}

line ~ /^\/\/go:/ { next }

line ~ /^\/\// { sub(/^\/\/[\/!]?[[:space:]]*/, "", line); read_prose(line); next }

# A comment that a blank line follows presents the file, not the next name.
line == "" { judge(""); next }

line ~ /^(#!?\[|@)/ { next }

{ judge(line) }

END { if (prose) judge("") }
