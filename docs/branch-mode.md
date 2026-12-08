# Branch mode

With `turbocov.branches=1`, turbocov also records which branches ran. A branch is a block of code that PHP
enters at one point and runs to its end: the body of an `if`, each operand of `||`, each arm of a `match`,
the body of a loop. These are the basic blocks of the control flow graph that PHP builds for each function.
Code that cannot run is not a branch.

The setting is read when PHP starts, like `turbocov.collect_paths`. It is off by default, and line coverage is
the same with it and without it.

```php
\turbocov\start();
// ... run the code ...
$result = \turbocov\stop_with_branches();

$result['lines'];    // file => line => 1, as stop() gives
$result['branches']; // file => function => the numbers of the branches that ran since start()

\turbocov\get_executable_branches($files); // file => function => [first line, last line] of each branch
```

A function has the name `Class::method`, the name of the function or of the closure, or `{main}` for the code
of the file. When two functions of a file have the same name, the later one has `#2` after its name.

The first probe of a block tells that the block ran. A block that has no probe for a line gets a probe of its
own. A probe fires one time between `start()` and `stop()`, so branch mode costs what line coverage costs.

## Files that no code loaded

```php
\turbocov\compile_file($file); // true when PHP compiled the file
```

This function compiles a file and does not run it. After that, `get_executable_lines()` and
`get_executable_branches()` know the file, and a report can count its lines and its branches as not covered.
PHP declares the functions of the file and not its classes. Use a process that runs no other code.

## What branch mode does not report

- Which exit of a branch the code took, and which paths through a function ran.
