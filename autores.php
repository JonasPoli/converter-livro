<?php


require 'reforma.php';

$dir = "./fase02/";
$dh  = opendir($dir);
while (false !== ($filename = readdir($dh))) {
    $files[] = $filename;
}

sort($files);
print_r($files);


  //citacao de nome de espiritos
    $autores = "Luiz Delfino|Luiz Guimarães|Arnold Souza|JOANNA DE ÂNGELIS|ANTÔNIO J. FREIRE|Antonio Pimentel|Sóror Virginie Marie|Marie de Martinelli|Maria das Graças|Joanna de Ângelis|Joanna de Ângelis|César de Araújo Mafra|Álvaro Júlio Belchior da Fonseca|Augusto Linhares|ROBERTO MUSZKAT|David Muszkat|Juvenal Galeno|Caírbar Schutel|Mário de Azevedo|Albérico loboJuvenal Galeno|Ivan Albuquerque|Augusto de Oliveira|Teotônio freire|Lopes Filho|Martins Coelho|Correia de araújo|Fidélis alves|Albérico lobo|Américo falcão|Eugênio rubião|Regueira costa|Colombina|José nava|Marianna|Gastão de castro|PEDRO SILVA|Silva lobato|Otávio Kelly|Batuíra|Martins Coelho|Antônio chaves|Antero de Quental|Emmanuel|Pedro D´Alcântara|CÁRMEN CINIRA|ARLINDO COSTA|EURIPEDES BARSANULFO|CORNÉLIO PIRES|NEIO LÚCIO|LEÔNCIO CORREIA|FRANCISCA CLOTILDE|FRANCISCO DO MONTE ALVERNE|ANDRÉ LUIZ|JOÃO DE DEUS|CONÉRLIO PIRES|JOÃO DE CARVALHO|\(Antero De Quental\)|Neio Lúcio|Silveira de Carvalho|Azevedo Cruz|Sabino Batista|Deraldo Neville|Veneranda|Ormando Candelário|Sebastião Rios|Chiquito de Moraes|Walter|Wady Ahahão|Yolanda Cezar|José Henrique da Veiga Jardim|Lelia de Amorim Nogueira|Pedro Biondi|Maria Luiza Vieira|Aristóclides Martins Freitas|Adélia Machado Figueiredo|Alice Teresa Dias Decenço|Ediné Almeida Silva de Paiva|Augusta Soares Gregoris|Lucy Yanez Silva|Maria Acácia Maciel Cassanha|Maria D. Perrone|Laura Moreira de Abreu|Alberto Fernando Filho|Salete Richetti Parisi|Thereza Malafronto|José Gonçalves Pereira|Rubens Silvio Germinhasi|Eurípedes Barsanulfo|Valérium|S.J. Haddad|Aura Celeste|Militão Pacheco|Lameira de Andrade|Caíbar Schutel|Ewerton Quadros|Augusto Silva|Fabiano de Cristo|Francisco C. Xavier|Amélia Rodrigues|DIVALDO PEREIRA FRANCO|Amaral Ornelas|Cerinto|Francisco Menezes Dias Da Cruz|F. Labouriau|José Silvério|João de Deus|Alma Eros|IRMÃO X|Eustáquio|Maria Celeste|Humberto de Campos|Aniceto|Néio Lúcio|José Silverio Horta|Auta de Souza|Anália Franco|Memei|Ruy|Pedro D´Alcantara|Carmen Cinira|Aparecida|Souza Caldas|Rodrigues de Abreu|Hilário Silva|Abilio Guerra Junqueiro|Abílio Guerra Junqueiro|Adelmar Tavares|Aderaldo Ferreira de Araújo|Agostinho|Albino Teixeira|Alex|Almerindo Martins De Castro|Alphonsus Guimarães|Amaral Ornellas|André|André Luiz|Antero De Quental|Antônio Francisco Lisboa \(o Aleijadinho\)|Antonio Lamego|Antônio Martins|Antony Leon.|Arthur Da Távola|Augusto De Lima|Augusto Dos Anjos|Áureo|Auta De Souza|Bastos Tigre|Belmiro Braga|Bezerra De Menezes|Bezerra Menezes|Bittencourt Sampaio|Boris Freire|Bóris Freire|Camille Flammarion|Camilo De Mattos|Carlos A Baccelli|Carlos Gondim|Carlos Lomba|Carmem Cinira|Casemiro Cunha|Casemiro De Abreu|Casimiro Cunha|Castro Alves|Catulo da Paixão Cearense|Charles Darwin|Chico Xavier|Chico Xavier\/emmanuel|Cipriano Jucá|Ciro Silva|Cleómenes Campos|Clóvis Amorim|Cornélio Pires|Corrêa Junior|Crise De Gênios|Cruz E Souza|Dalmo Florence|Eça De Queirós|Elvar|Emílio De Menezes|Emmanuel|Enéias Tavares Dos Santos|Espírito: Meimei|Francisco Cândido Xavier|Francisco Octaviano|Franklin de Almeida|Gênios E Póstumos|Gil Amora|Guilherme March|Hermes Fontes|Hernani T\. Sant’anna|Humberto De Campos|Humberto De Campos\.|Irmão José|Irmão X|Ivan De Albuquerque|Jacob Netto|Jacy Pacheco|Jaks Aboab|Janael|Jesus Gonçalves|João De Deus|Jorge De Lima|José Albano|José de Castro|José Do Patrocínio|José Grosso|Josélia|Josué da Cruz|Judas Isgorogota|Lamartine Babo|Letícia|Lineu De Paula Leão Junior|Lopes Sá|Lourenço Prado|Lucano dos Reis|Luciano Reis|Lulu Parola|Lulú Parola|M.M.B. Du Bocage|Marcelo Gama|Maria Dolores|Maria João De Deus|Marta|Meimei|Miguel|Milton da Cruz|Moacir De Almeida|Múcio Teixeira|Murilo Buarque|Na Federação Espírita Do Paraná|Natal Machado|Natur de Assis|Nilo Peçanha|Nina|Nina Arueira|Noel de Carvalho|Ofélia de Lucena Osias|Olavo Bilac|Olegário Mariano|Ormando Candelária|Oscar Batista|Pedro|Pedro D’alcântara|Pedro D´ Alcântara|Pedro Silva|Quintino Cunha|Rangel Coelho|Rodrigues De Abreu|Rogaciano Leite|Rosângela C\. Lima|Ruy Apocalypse|S. Lasneau|Scheilla|Sebastião Lasneau|Silveira Carvalho|Silvio Fontoura|Souza Lobo|Sylvio Fontoura|Targélia Barreto|Therezinha|Toninho Bittencourt|Ulisses Bezerra|Um Emissário De Ismael|Vallado Rosas|Vivita Cartier|Zé da Luz|Pedro de Alcantara|Agar|Ismael Souto|Thereza|Abel Gomes|Anthero de Quental|Arnold Souza";

foreach ($files as $index => $file) {
    if ($file<> '.' && $file<>'..' && $file<>'.DS_Store') {
        var_dump($file);


        $ext = pathinfo($file, PATHINFO_EXTENSION);
        $filename = pathinfo($file, PATHINFO_FILENAME);
        $newFile = 'fase03/'.$filename . 'autores_3.' . $ext;


        $resposta = file_get_contents($dir.$file);



        // ação mínima
        $autores = strtolower($autores);
        $origem[1] = "/\n($autores)\n/";

        $autores = ucfirst($autores);
        $origem[2] = "/\n($autores)\n/";

        $autores = strtoupper($autores);
        $origem[3] = "/\n($autores)\n/";     

        $destino[1] = "<p class=\"fonte\">$1</p>";
        $destino[2] = "<p class=\"fonte\">$1</p>";
        $destino[3] = "<p class=\"fonte\">$1</p>";



        for ($i=1; $i < 4; $i++) { 
            var_dump($origem[$i]);
            var_dump($destino[$i]);
            $resposta =  preg_replace($origem[$i], $destino[$i], $resposta);
        }


        $handle = fopen($newFile, 'w') or die('Cannot open file:  ' . $newFile);
        fwrite($handle, $resposta);
        echo PHP_EOL . ' Arquivo criado com sucesso: ' . $newFile . PHP_EOL;

    }
}


