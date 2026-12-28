package main

import (
	"fmt"
	"go/ast"
	"math"
	"strings"
)

const (
	lineLimit      = 30
	parameterLimit = 3
	creationLimit  = 7
)

func (s source) faults() []string {
	var faults []string

	ast.Inspect(s.tree, func(node ast.Node) bool {
		switch function := node.(type) {
		case *ast.FuncDecl:
			faults = append(faults, s.tooManyParameters(function.Type, s.limitOf(function))...)
			faults = append(faults, s.tooLong(function.Body)...)
			faults = append(faults, s.tooDeep(function)...)
		case *ast.FuncLit:
			faults = append(faults, s.tooManyParameters(function.Type, parameterLimit)...)
		}

		return true
	})

	return faults
}

func (s source) limitOf(function *ast.FuncDecl) int {
	switch function.Name.Name {
	case "Routes", "Listeners", "Schedules":
		return math.MaxInt
	}

	if function.Recv == nil && s.creates(function.Type) {
		return creationLimit
	}

	return parameterLimit
}

func (s source) creates(function *ast.FuncType) bool {
	if function.Results == nil {
		return false
	}

	result := function.Results.List[0].Type
	if pointer, isPointer := result.(*ast.StarExpr); isPointer {
		result = pointer.X
	}

	name, isLocal := result.(*ast.Ident)

	return isLocal && s.structs[name.Name]
}

func (s source) tooManyParameters(function *ast.FuncType, limit int) []string {
	count := 0

	for _, field := range function.Params.List {
		if !isContext(field.Type) {
			count += max(1, len(field.Names))
		}
	}

	if count <= limit {
		return nil
	}

	return []string{fmt.Sprintf(
		"%s: this function has %d parameters, and the limit is %d. Name the value that groups those that go together, "+
			"or split the function by responsibility. Never hide them in a map.",
		s.files.Position(function.Pos()), count, limit,
	)}
}

func isContext(kind ast.Expr) bool {
	selector, isSelector := kind.(*ast.SelectorExpr)
	if !isSelector {
		return false
	}

	from, isPackage := selector.X.(*ast.Ident)

	return isPackage && from.Name == "context" && selector.Sel.Name == "Context"
}

func (s source) tooLong(body *ast.BlockStmt) []string {
	if body == nil {
		return nil
	}

	first, last := s.files.Position(body.Lbrace).Line, s.files.Position(body.Rbrace).Line
	count := 0

	for _, line := range s.lines[first:max(first, last-1)] {
		line = strings.TrimSpace(line)
		if line != "" && !strings.HasPrefix(line, "//") {
			count++
		}
	}

	if count <= lineLimit {
		return nil
	}

	return []string{fmt.Sprintf(
		"%s: this function has %d lines, and the limit is %d. Name one of its steps after what it does, and make it "+
			"a function. Never cut it into \"part 1\" and \"part 2\".",
		s.files.Position(body.Pos()), count, lineLimit,
	)}
}
