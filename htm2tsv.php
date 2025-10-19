<?php


require 'reforma.php';

echo "There are $argc arguments\n";

for ($i = 0; $i < $argc; $i++) {
    echo $argv[$i] . "\n";
}

if (!isset($argv[1])) {
    echo 'O nome do arquivo deve ser especificado' . PHP_EOL;
    exit;
}


$file = $argv[1];


$ext = pathinfo($file, PATHINFO_EXTENSION);
$filename = pathinfo($file, PATHINFO_FILENAME);
$newFile = $filename . '.tsv';


$content = file_get_contents($dir.$file);

$resposta = html2tsv($content);


$handle = fopen($newFile, 'w') or die('Cannot open file:  ' . $newFile);
fwrite($handle, $resposta);
echo PHP_EOL . ' Arquivo criado com sucesso: ' . $newFile . PHP_EOL;

    



