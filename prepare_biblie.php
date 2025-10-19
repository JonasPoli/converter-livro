<?php




$dir = "./fase00/";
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
        $newFile = 'fase01/'.$filename .'.'. $ext;


        $resposta = file_get_contents($dir.$file);
        $resposta.='
';


        


        // quebrar versos em novas linhas
        $resposta =  preg_replace("/([0-9]{1,3})\:([0-9]{1,3}) /", "\n\n$1:$2\n", $resposta);

        // Remover números dos meios
        $resposta =  preg_replace("/([0-9]{1,3})\:([0-9]{1,3})\n(.*?)[0-9](.*?)/", "\n\n$1:$2\n$3 $4", $resposta);
        $resposta =  preg_replace("/([0-9]{1,3})\:([0-9]{1,3})\n(.*?)[0-9](.*?)[0-9](.*?)/", "\n\n$1:$2\n$3 $4", $resposta);
        $resposta =  preg_replace("/([0-9]{1,3})\:([0-9]{1,3})\n(.*?)[0-9](.*?)[0-9](.*?)[0-9](.*?)/", "\n\n$1:$2\n$3 $4", $resposta);
        $resposta =  preg_replace("/([0-9]{1,3})\:([0-9]{1,3})\n(.*?)[0-9](.*?)[0-9](.*?)[0-9](.*?)[0-9](.*?)/", "\n\n$1:$2\n$3 $4", $resposta);

        // remover notas
        $resposta =  preg_replace("/\n([0-9]{1,3})\.(.*?)\n/", "\n", $resposta);
        $resposta =  preg_replace("/\n([0-9]{1,3})\.(.*?)\n/", "\n", $resposta);
        $resposta =  preg_replace("/\n([0-9]{1,3})\.(.*?)\n/", "\n", $resposta);
        $resposta =  preg_replace("/\n([0-9]{1,3})\.(.*?)\n/", "\n", $resposta);
        $resposta =  preg_replace("/\n([0-9]{1,3})\.(.*?)\n/", "\n", $resposta);
        $resposta =  preg_replace("/\n([0-9]{1,3})\.(.*?)\n/", "\n", $resposta);
        $resposta =  preg_replace("/\n([0-9]{1,3})\.(.*?)\n/", "\n", $resposta);

        // Retirar espaços
        $resposta =  preg_replace("/ (\!|\.|\?|\:|\;)/", "$1", $resposta);
        $resposta =  preg_replace("/ \n/", "\n", $resposta);
        $resposta =  preg_replace("/  /", " ", $resposta);


        // varrer texto tratado
        $array = explode(PHP_EOL, $resposta);

        $capitulo = 0;
        $verso = 0;
        $assunto = '';
        $versiculo = '';
        foreach ($array as $key => $line) {

            if ( (strlen($line) < 7) and (strlen($line) > 2)     and  (strpos($line, ':') > 0)){

                $vArray = explode(':', $line);

                $capitulo = $vArray[0];
                $versiculo = $vArray[1];
                echo 'Capítulo: '.$capitulo.' verso: '.$versiculo.PHP_EOL;

            }


            if ( strlen($line) > 7){

                // verificar se é um título
                $verify =  preg_replace("/(.*?)\((.*?)\)/", "$1", $line);
                if ($verify == strtoupper($verify)){
                    echo 'Assunto: '.$line.PHP_EOL;
                } else {
                    $words = preg_replace('/\d/', '', $line );
                    echo 'Texto: '.$words.PHP_EOL;
                }

                echo "INSERT INTO `biblia_verse` (`id`, `version_id`, `book_id`, `chapter`, `text`, `verse`, `external_id_id`, `subject`, `user_id`) VALUES (NULL, '17', '40', '17', 'texto_do_verso', '2', '1', 'assunto', '2');";
            }

            


        }


        //$resposta = bibleReference($resposta,0);

        $handle = fopen($newFile, 'w') or die('Cannot open file:  ' . $newFile);
        fwrite($handle, $resposta);
        echo PHP_EOL . ' Arquivo criado com sucesso: ' . $newFile . PHP_EOL;

    }
}
