<?php


require 'reforma.php';

$dir = "./fase01/";
$dh  = opendir($dir);
while (false !== ($filename = readdir($dh))) {
    $files[] = $filename;
}

sort($files);
print_r($files);

foreach ($files as $index => $file) {
    if ($file<> '.' && $file<>'..' && $file<>'.DS_Store') {
        var_dump($file);


        $ext = pathinfo($file, PATHINFO_EXTENSION);
        $filename = pathinfo($file, PATHINFO_FILENAME);
        $newFile = 'fase02/'.$filename . '_2.' . $ext;


        $content = file_get_contents($dir.$file);

        $resposta = aplicarReforma($content);


        // Corrigir erro ao qubrar linhas
        $resposta =  preg_replace("/Prof.\n/", "Professor ", $resposta);
        $resposta =  preg_replace("/([a-z])\n\-/", "$1 - ", $resposta);
        $resposta =  preg_replace("/\;\n([a-z])/", "; $1", $resposta);
        $resposta =  preg_replace("/Cap\.\n/", "Cap. ", $resposta);





        $handle = fopen($newFile, 'w') or die('Cannot open file:  ' . $newFile);
        fwrite($handle, $resposta);
        echo PHP_EOL . ' Arquivo criado com sucesso: ' . $newFile . PHP_EOL;

    }
}


