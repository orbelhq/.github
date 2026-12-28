package main

import (
	"go/ast"
	"go/parser"
	"go/token"
	"io/fs"
	"path"
	"strings"
)

type source struct {
	files   *token.FileSet
	tree    *ast.File
	lines   []string
	structs map[string]bool
}

func inspectFolder(project fs.FS, folder string) ([]string, error) {
	paths, err := fs.Glob(project, path.Join(folder, "*.go"))
	if err != nil {
		return nil, err
	}

	files := token.NewFileSet()
	structs := map[string]bool{}
	sources := make([]source, 0, len(paths))

	for _, name := range paths {
		text, err := fs.ReadFile(project, name)
		if err != nil {
			return nil, err
		}

		tree, err := parser.ParseFile(files, name, text, parser.SkipObjectResolution)
		if err != nil {
			return nil, err
		}

		collectStructs(tree, structs)

		sources = append(sources, source{files, tree, strings.Split(string(text), "\n"), structs})
	}

	var faults []string

	for _, one := range sources {
		faults = append(faults, one.faults()...)
	}

	return faults, nil
}

func collectStructs(file *ast.File, structs map[string]bool) {
	ast.Inspect(file, func(node ast.Node) bool {
		declared, isType := node.(*ast.TypeSpec)
		if !isType {
			return true
		}

		if _, isStruct := declared.Type.(*ast.StructType); isStruct {
			structs[declared.Name.Name] = true
		}

		return true
	})
}
