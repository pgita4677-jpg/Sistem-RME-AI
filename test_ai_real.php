<?php

$python = "python ai/prediksi.py";

$cmd = $python . " 45 140 90 80 18 36 98 200 60 170 " . str_repeat("0 ", 35);

$output = shell_exec($cmd . " 2>&1");

echo "<pre>";
echo "COMMAND:\n";
echo $cmd;
echo "\n\nOUTPUT:\n";
var_dump($output);
echo "</pre>";

?>