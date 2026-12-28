package main

import (
	"fmt"
	"go/ast"
)

const nestingLimit = 2

type nesting struct {
	level   int
	opened  []int
	chained map[ast.Node]bool
}

// A closure keeps the level of what surrounds it, so it cannot hide one more.
func (s source) tooDeep(function *ast.FuncDecl) []string {
	var faults []string

	around := nesting{chained: map[ast.Node]bool{}}

	ast.Inspect(function, func(node ast.Node) bool {
		if node == nil {
			around.leave()

			return true
		}

		if around.enter(node) && around.level == nestingLimit+1 {
			faults = append(faults, s.deepFault(node))
		}

		return true
	})

	return faults
}

// Says whether the node adds a level.
func (n *nesting) enter(node ast.Node) bool {
	added := 0

	switch block := node.(type) {
	case *ast.IfStmt:
		// An "else if" stays at the level of the first if, although the tree puts it inside.
		n.chained[block.Else] = true

		if !n.chained[block] {
			added = 1
		}
	case *ast.ForStmt, *ast.RangeStmt, *ast.SwitchStmt, *ast.TypeSwitchStmt, *ast.SelectStmt:
		added = 1
	}

	n.level += added
	n.opened = append(n.opened, added)

	return added > 0
}

func (n *nesting) leave() {
	last := len(n.opened) - 1
	n.level -= n.opened[last]
	n.opened = n.opened[:last]
}

func (s source) deepFault(node ast.Node) string {
	return fmt.Sprintf(
		"%s: more than %d levels of nesting. Send the abnormal case out first, or name the inner block as a function.",
		s.files.Position(node.Pos()), nestingLimit,
	)
}
