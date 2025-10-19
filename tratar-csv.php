<?php

if (!isset($argv[1]))
{
    echo '
    Forneça o nome do arquivo
    ';
    exit;
}


if (($handle = fopen($argv[1], "r")) !== FALSE) {
    $a = array();
    $t = array();
    $colunaVersiculo = 0;
    $row = 1;
    $rowArray = 1;
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {



        $num = count($data);
        if ($row == 1){
            for ($c=0; $c < $num; $c++) {
                $t[$c]=$data[$c];
                if ($data[$c] == 'Versículo'){
                    $colunaVersiculo = $c;
                }
            }

        }

       // echo "<p> $num campos na linha $row: <br /></p>\n";
        $row++;
        if (strpos( $data[$colunaVersiculo], '-') === false) {
            for ($c = 0; $c < $num; $c++) {
                $a[$rowArray][$c]=$data[$c];
            }
            $rowArray++;
        } else {

            $partes = explode('-',$data[$colunaVersiculo]);
            $inicio = (int) $partes[0];
            $fim = (int) $partes[1];
            $fim ++;

            for ($j=$inicio; $j < $fim; $j++) {

                for ($c = 0; $c < $num; $c++) {
                    $a[$rowArray][$c]=$data[$c];
                }
                $a[$rowArray][$colunaVersiculo]=$j;
                $rowArray++;

             }


        }
    }
    fclose($handle);


}



$ext  = pathinfo($argv[1], PATHINFO_EXTENSION);
$name = pathinfo($argv[1], PATHINFO_FILENAME);




$arquivoDestino = $name.'_2.'.$ext;

$fp = fopen($arquivoDestino, 'w');

foreach ($a as $linha) {
    fputcsv($fp, $linha);
}

fclose($fp);

echo '
Foi gerado um documento '.$arquivoDestino.'
';
