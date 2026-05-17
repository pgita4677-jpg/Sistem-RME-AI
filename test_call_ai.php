<?php

$python = "python"; 
$cmd = $python . " test_ai.py 2>&1";

$output = shell_exec($cmd);

echo "<pre>";
var_dump($output);
echo "</pre>";

?>