--TEST--
compile_file() makes the lines and the branches of a file known, and does not run the file
--EXTENSIONS--
turbocov
--INI--
turbocov.collect_paths={PWD}/fixtures
turbocov.branches=1
--FILE--
<?php
$file = __DIR__ . '/fixtures/branches.php';

var_dump(\turbocov\compile_file($file));

$lines = array_keys(\turbocov\get_executable_lines([$file])[$file]);
sort($lines);
echo json_encode($lines), "\n";
echo json_encode(array_map('count', \turbocov\get_executable_branches([$file])[$file])), "\n";

\turbocov\start();
echo json_encode(\turbocov\stop_with_branches()), "\n";
?>
--EXPECT--
bool(true)
[5,6,7,10,15,17,18,21,26,28]
{"{main}":1,"either":5,"count_up":7,"never_called":3}
{"lines":[],"branches":[]}
