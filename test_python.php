<?php

$output = shell_exec("python --version");

echo "<pre>";
var_dump($output);
echo "</pre>";

?>