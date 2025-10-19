<?php


require 'reforma.php';

$dir = "./fase02/";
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
        $newFile = 'fase03/'.$filename . '_3.' . $ext;


        $content = file_get_contents($dir.$file);

        $resposta = secoundAction($content);


    $resposta = preg_replace("/\(([0-9]{1,4}):([0-9]{1,4})-([0-9]{1,4})\)/", "$1:$2-3", $resposta);

    // Corrigir erro de parágrafo em letras gregas
    $resposta = preg_replace("/([α-ωΑ-Ω])\<p\>(.*?)\<\/p\>/", "$1$2", $resposta);
    $resposta = preg_replace("/([\u0591-\u05F4])<p\>(.*?)\<\/p\>/", "$1$2", $resposta);
    $resposta = preg_replace("/([α-ωΑ-Ω])\<p\>([α-ωΑ-Ω])/", "$1$2", $resposta);


        //$resposta = bibleReference($resposta, 0);




        $handle = fopen($newFile, 'w') or die('Cannot open file:  ' . $newFile);
        fwrite($handle, $resposta);
        echo PHP_EOL . ' Arquivo criado com sucesso: ' . $newFile . PHP_EOL;

    }
}


