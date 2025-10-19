<?php

function html2tsv($resposta)
{
    $resposta = preg_replace('/\n\n/', "\n",$resposta );
    return $resposta;
}





function superReplace($pesquisarPor, $substituirPor, $resposta)
{
    $resposta = str_replace($pesquisarPor, $substituirPor, $resposta);


    foreach ($pesquisarPor as $index => $item) {
        $pesquisarPor[$index] = mb_strtoupper($item);
    }

    foreach ($substituirPor as $index => $item) {
        $substituirPor[$index] = mb_strtoupper($item);
    }

    $resposta = str_replace($pesquisarPor, $substituirPor, $resposta);


    foreach ($pesquisarPor as $index => $item) {
        $pesquisarPor[$index] =  mb_convert_case($item,  MB_CASE_TITLE);
    }

    foreach ($substituirPor as $index => $item) {
        $substituirPor[$index] =  mb_convert_case($item,  MB_CASE_TITLE);
    }
    $resposta = str_replace($pesquisarPor, $substituirPor, $resposta);


    foreach ($pesquisarPor as $index => $item) {
        $pesquisarPor[$index] = mb_strtolower($item);
    }

    foreach ($substituirPor as $index => $item) {
        $substituirPor[$index] = mb_strtolower($item);
    }
    $resposta = str_replace($pesquisarPor, $substituirPor, $resposta);

    return $resposta;




    foreach ($pesquisarPor as $index => $item) {
        $pesquisarPor[$index] = htmlentities($item);
    }

    foreach ($substituirPor as $index => $item) {
        $substituirPor[$index] = htmlentities($item);
    }
    $resposta = str_replace($pesquisarPor, $substituirPor, $resposta);

    return $resposta;

}



function aplicarReforma($resposta)
{


    //Adiciona uma linha antes e depois
    $resposta = "\n".$resposta."\n";

    $br = '
    ';

    // Ajustes iniciais

    // Linhas que começam com espaço
    $resposta = str_replace(' ', ' ', $resposta);
    $resposta = str_replace(' ', ' ', $resposta);

    $resposta =  preg_replace("/                      /", "", $resposta);
    $resposta =  preg_replace("/(\n[ ]{1,380})/", "\n", $resposta);
    $resposta =  preg_replace("/( \n)/", "\n", $resposta);
    $resposta =  preg_replace("/\n /", "\n", $resposta);


    //Remover espaço no fim das linhas
    $resposta =  preg_replace("/[ ]{1,380}\n/", "\n", $resposta);
    $resposta =  preg_replace("/  \n/", "\n", $resposta);

    //Retirar espaços duplos
    $resposta =  preg_replace("/  /", " ", $resposta);

    for ($i=0; $i < 100; $i++) {
        $resposta =  str_replace("  ", " ", $resposta);
    }


    // unir ponto no fim de linha separado com espaço
    $resposta =  preg_replace("/ \.\n/", ".\n", $resposta);




    // Quebra de linha
    $resposta =  preg_replace("/([a-zà-ú']) \n([a-zà-ú'])/", "$1 $2", $resposta);
    $resposta =  preg_replace("/([a-zà-ú']), \n([a-zà-ú'])/", "$1, $2", $resposta);


    // Colocar Capítulos
        $resposta =  preg_replace("/\n(CAPÍTULO|Capítulo) ([0-9]{1,3})\n/", "\n\n\n# Capítulo $2\n\n", $resposta);
        $resposta =  preg_replace("/\n(CAPÍTULO|Capítulo)  ([0-9]{1,3})\n/", "\n\n\n# Capítulo $2\n\n", $resposta);

        $resposta = str_replace("\nCAPÍTULO", "\n\n\n# Capítulo ", $resposta);


        // Corrigir os nomes errados de Joanna
        $resposta = str_replace('JOANNA DE ÃNGELIS', 'Joanna de Ângelis',$resposta);
        $resposta = str_replace('JOANNA DEÂNGELIS', 'Joanna de Ângelis',$resposta);
        $resposta = str_replace('JOANNA DE  NGELIS', 'Joanna de Ângelis',$resposta);
        $resposta = str_replace('JOANNA DE  NGELIS', 'Joanna de Ángc-lis',$resposta);



    //citacao de nome de espiritos
    $autores = "Lins de Vasconcelos|Djalma Montenegro de Farias|Rabindranath Tagore|José Lopes Netto|Ignotua|Osias Gonçalves|Pe. Natividade|Marco Prisco|Léon Denis|Manoel Philomeno de Miranda|Lins de Vasconcellos|Vianna de Carvalho|Francisco SpineUi|FERNANDO DE LACERDA|LINS DE VASCONCELOS|MANOEL P. DE MIRANDA|CARNEIRO DE CAMPOS|V IANNA DE CARVALHO|VIAN NA DE CARVALHO|IG NOTUS|EURÍPEDES BARSANULFO|GABRIEL DELANNE|IVON COSTA|VICTOR HUGO|VIANNA DE CARVALHO|MIGUEL VIVES Y VIVES|QUINTIN LOPEZ|DANIEL SUAREZ ARTAZU|PE. GERMAN|AMALIA DOMINGO SOLER|JOÃO DE BRITO|ANTÔNIO J. FREIRE|MARCELO RIBEIRO|MARCO PRISCO|Antonio Pimentel|O Espírito da Verdade O Evangelho Segundo o Espiritismo|Médium Nilta Sônia Pádua|Bezerra de Menezes|Antonio Pimentel|Sóror Virginie Marie|Marie de Martinelli|Maria das Graças|Nilson de Souza Pereira|Benedita Fernandes|Miguel de Jesus Sardano|MANOEL PHILOMENO DE MIRANDA|Joanna de Ângelis|AMÉLIA RODRIGUES|Augusto|Carlos Alberto \(Tato\)|Wady Abrahão Filho|Volquimar|Jair Presente|Sérgio Tadeu Rodrigues Bacci|Euriclides Formiga|Mariza Lorena Babini|Adilson Cargnelutti|Nerci Maria Cardoso|Jussane Cristina Leite|Mirna Lagorga|Sérgio Tadeu Rodrigues  Bacci|Maria Célia Marcondes|Laura Maria Machado Pinto|Carlos Alexandre da Silva Paraizo|Carlos Alberto Elisei|Judith Moraes Dias|Judith Moraes Dias|Claudia Aparecida Guimarães Leite|José Demathê Filho|Wanda Maria Czarnobay|Maria Helena Marcondes|Avelino Ginjo|Sérgio Tadeu Rodrigues  Bacci|Liane Helena Anéas de Paula|Celso Cassanha|Jovino Guedes|Moisés Maia|William José Guagliardi|Luiz de Oliveira|Beatriz Galves|José Donizetti Bedaqui|Luiz Ricardo Maffei|Wilk Ferreira de Souza|Nathaniel J. F. Xavier de Albuquerque|Waldemar Vieira|Sérgio Roberto Decenço|Paulo Eduardo Teixeira da Silva|Antônio Martinez Collis|Túlia Maura D. Baptista Mendes|José Luiz Marques Ferreira|Jane Furtado Koerich|Aluísio Maciel|Pedro Augusto Souza Gonçalves|Carlos Alberto Andrade Santoro|Domingos Pignatari|Carmem Galves Latorre|Haroldo Soares Portella|Hilton Monteiro da Rocha|Luciano Fábio Perutich|José Donizetti|Frederico Birnstiel|Gerard Patrick Castelnaud|Roberto de Salas|Ângelo Luizari Filho|Paulo Marcelo Reis Azevedo|Germano Sestini|Luciano Fábio Perutich|Pedro Rufino|Gilberto Cuencas Dias|Egle Aparecida|Eduardo Ruiz Dellalio|Marco Antônio Migotto|Fátima Solange Assis Campos|Edna Telma Pena|Lidaí Benini|Carlos Alberto|Romeu Azevedo de Menezes|Denize Freire Valença|Manoel Paulo Monteiro|Aldarico Montaldi Filho|Kalil José Barbosa Chicaybam|Juraci Borges Mendonça de Almeida|Paulo Sérgio da Costa|Ricardo Tuñas Costa Leite|Luiz Orlando Rodrigues Cardoso|Sérgio de Almeida e Souza|Carlos Alberto dos Santos Dias|Humberto Furlan|Carlos Alberto Dos Santos Costa|Carlos César|Rui Vagner Garcia|Pedro Luís Pantaléo|Antônio Carlos Mundim|Eduardo Budaszewski|Ivone Martins Zazino|Orlando Van Erven Filho|Hilário Sestini|Maura Araújo Javarini|Pedro Rufino|Sylvio Júnior|Carlos Eduardo Frankenfeld de Mendonça|César de Araújo Mafra|Cícero Barbosa Lima Júnior|Álvaro Júlio Belchior da Fonseca|Augusto Linhares|ROBERTO MUSZKAT|David Muszkat|Juvenal Galeno|Caírbar Schutel|Mário de Azevedo|Albérico loboJuvenal Galeno|Ivan Albuquerque|Augusto de Oliveira|Teotônio freire|Lopes Filho|Martins Coelho|Correia de araújo|Fidélis alves|Albérico lobo|Américo falcão|Eugênio rubião|Regueira costa|Colombina|José nava|Marianna|Gastão de castro|PEDRO SILVA|Silva lobato|Otávio Kelly|Batuíra|Martins Coelho|Antônio chaves|Antero de Quental|Emmanuel|Pedro D´Alcântara|CÁRMEN CINIRA|ARLINDO COSTA|EURIPEDES BARSANULFO|CORNÉLIO PIRES|NEIO LÚCIO|LEÔNCIO CORREIA|FRANCISCA CLOTILDE|FRANCISCO DO MONTE ALVERNE|ANDRÉ LUIZ|JOÃO DE DEUS|CONÉRLIO PIRES|JOÃO DE CARVALHO|\(Antero De Quental\)|Neio Lúcio|Silveira de Carvalho|Azevedo Cruz|Sabino Batista|Deraldo Neville|Veneranda|Ormando Candelário|Sebastião Rios|Chiquito de Moraes|Walter|Wady Ahahão|Yolanda Cezar|José Henrique da Veiga Jardim|Lelia de Amorim Nogueira|Pedro Biondi|Maria Luiza Vieira|Aristóclides Martins Freitas|Adélia Machado Figueiredo|Alice Teresa Dias Decenço|Ediné Almeida Silva de Paiva|Augusta Soares Gregoris|Lucy Yanez Silva|Maria Acácia Maciel Cassanha|Maria D. Perrone|Laura Moreira de Abreu|Alberto Fernando Filho|Salete Richetti Parisi|Thereza Malafronto|José Gonçalves Pereira|Rubens Silvio Germinhasi|Eurípedes Barsanulfo|Valérium|S.J. Haddad|Aura Celeste|Militão Pacheco|Lameira de Andrade|Caíbar Schutel|Ewerton Quadros|Augusto Silva|Fabiano de Cristo|Francisco C. Xavier|Amélia Rodrigues|DIVALDO PEREIRA FRANCO|Amaral Ornelas|Cerinto|Francisco Menezes Dias Da Cruz|F. Labouriau|José Silvério|João de Deus|Alma Eros|IRMÃO X|Eustáquio|Maria Celeste|Humberto de Campos|Aniceto|Néio Lúcio|José Silverio Horta|Auta de Souza|Anália Franco|Memei|Ruy|Pedro D´Alcantara|Carmen Cinira|Aparecida|Souza Caldas|Rodrigues de Abreu|Hilário Silva|Abilio Guerra Junqueiro|Abílio Guerra Junqueiro|Adelmar Tavares|Aderaldo Ferreira de Araújo|Agostinho|Albino Teixeira|Alex|Almerindo Martins De Castro|Alphonsus Guimarães|Amaral Ornellas|André|André Luiz|Antero De Quental|Antônio Francisco Lisboa \(o Aleijadinho\)|Antonio Lamego|Antônio Martins|Antony Leon.|Arthur Da Távola|Augusto De Lima|Augusto Dos Anjos|Áureo|Auta De Souza|Bastos Tigre|Belmiro Braga|Bezerra De Menezes|Bezerra Menezes|Bittencourt Sampaio|Boris Freire|Bóris Freire|Camille Flammarion|Camilo De Mattos|Carlos A Baccelli|Carlos Gondim|Carlos Lomba|Carmem Cinira|Casemiro Cunha|Casemiro De Abreu|Casimiro Cunha|Castro Alves|Catulo da Paixão Cearense|Charles Darwin|Chico Xavier|Chico Xavier\/emmanuel|Cipriano Jucá|Ciro Silva|Cleómenes Campos|Clóvis Amorim|Cornélio Pires|Corrêa Junior|Crise De Gênios|Cruz E Souza|Dalmo Florence|Eça De Queirós|Elvar|Emílio De Menezes|Emmanuel|Enéias Tavares Dos Santos|Espírito: Meimei|Francisco Cândido Xavier|Francisco Octaviano|Franklin de Almeida|Gênios E Póstumos|Gil Amora|Guilherme March|Hermes Fontes|Hernani T\. Sant’anna|Humberto De Campos|Humberto De Campos\.|Irmão José|Irmão X|Ivan De Albuquerque|Jacob Netto|Jacy Pacheco|Jaks Aboab|Janael|Jesus Gonçalves|João De Deus|Jorge De Lima|José Albano|José de Castro|José Do Patrocínio|José Grosso|Josélia|Josué da Cruz|Judas Isgorogota|Lamartine Babo|Letícia|Lineu De Paula Leão Junior|Lopes Sá|Lourenço Prado|Lucano dos Reis|Luciano Reis|Lulu Parola|Lulú Parola|M.M.B. Du Bocage|Marcelo Gama|Maria Dolores|Maria João De Deus|Marta|Meimei|Miguel|Milton da Cruz|Moacir De Almeida|Múcio Teixeira|Murilo Buarque|Na Federação Espírita Do Paraná|Natal Machado|Natur de Assis|Nilo Peçanha|Nina|Nina Arueira|Noel de Carvalho|Ofélia de Lucena Osias|Olavo Bilac|Olegário Mariano|Ormando Candelária|Oscar Batista|Pedro|Pedro D’alcântara|Pedro D´ Alcântara|Pedro Silva|Quintino Cunha|Rangel Coelho|Rodrigues De Abreu|Rogaciano Leite|Rosângela C\. Lima|Ruy Apocalypse|S. Lasneau|Scheilla|Sebastião Lasneau|Silveira Carvalho|Silvio Fontoura|Souza Lobo|Sylvio Fontoura|Targélia Barreto|Therezinha|Toninho Bittencourt|Ulisses Bezerra|Um Emissário De Ismael|Vallado Rosas|Vivita Cartier|Zé da Luz|Pedro de Alcantara|Agar|Ismael Souto|Thereza|Abel Gomes|Anthero de Quental|Arnold Souza|Luiz Delfino|Luiz Guimarães|Arnold Souza";

   $resposta =  preg_replace("/\n($autores)\n/", "\n\n\n#fonte $1\n\n", $resposta);




    $autores = strtolower($autores);

    $resposta =  preg_replace("/\n(—|| |\()($autores)(|\.|| |\)|\)\.)\n/", "\n\n\n#fonte $2\n\n", $resposta);

    $autores = ucfirst($autores);
    $resposta =  preg_replace("/\n(—|| |\()($autores)(|\.|| |\)|\)\.)\n/", "\n\n\n#fonte $2\n\n", $resposta);

    $autores = strtoupper($autores);
    $resposta =  preg_replace("/\n(—|| |\()($autores)(|\.|| |\)|\)\.)\n/", "\n\n\n#fonte $2\n\n", $resposta);




    // tetector de datas
    $resposta =  preg_replace("/\n([1-3][0-9] de (Janeiro|Fevereiro|Março|Abril|Maio|Junho|Julho|Agosto|Setembro|Outubro|Novembro|Dezembro|janeiro|fevereiro|março|abril|maio|junho|julho|agosto|setembro|outubro|novembro|dezembro) de [1-2][0-9]{3})\n/", "\n\n\n#fonte $1 \n\n", $resposta);

    // Detector de datas
    $resposta =  preg_replace("/($autores) ([1-3][0-9] de (Janeiro|Fevereiro|Março|Abril|Maio|Junho|Julho|Agosto|Setembro|Outubro|Novembro|Dezembro|janeiro|fevereiro|março|abril|maio|junho|julho|agosto|setembro|outubro|novembro|dezembro) de [1-2][0-9]{3})\n/", "\n\n\n#fonte $1 \n\n", $resposta);


    $resposta =  preg_replace("/(.*?)\, (Portugal|Espanha|França|Espana|Itália|Holanda|Bélgica)(\,|) ([0-9]{1,2})(\.|\/)([0-9]{1,2})(\.|\/)([0-9]{2,4})\n/", "\n\n\n#fonte $1, $2, $4/$6/$8 \n\n", $resposta);


    //var_dump("/($autores) ([1-3][0-9] (Janeiro|Fevereiro|Março|Abril|Maio|Junho|Julho|Agosto|Setembro|Outubro|Novembro|Dezembro|janeiro|fevereiro|março|abril|maio|junho|julho|agosto|setembro|outubro|novembro|dezembro) [1-2][0-9]{3})\n/");exit;
    $resposta =  preg_replace("/($autores) ([1-3][0-9] (Janeiro|Fevereiro|Março|Abril|Maio|Junho|Julho|Agosto|Setembro|Outubro|Novembro|Dezembro|janeiro|fevereiro|março|abril|maio|junho|julho|agosto|setembro|outubro|novembro|dezembro) [1-2][0-9]{3})\n/", "\n\n\n#fonte $1, $2 \n\n", $resposta);
    $resposta =  preg_replace("/($autores)\n([1-3][0-9] (Janeiro|Fevereiro|Março|Abril|Maio|Junho|Julho|Agosto|Setembro|Outubro|Novembro|Dezembro|janeiro|fevereiro|março|abril|maio|junho|julho|agosto|setembro|outubro|novembro|dezembro) [1-2][0-9]{3})\n/", "\n\n\n#fonte $1, $2 \n\n", $resposta);



    // Detectar títulos
    $resposta =  preg_replace("/\n(I|II|III|IV|V|VI|VII|VIII|IX|X|XI|XII|XIII|XIV|XV|XVI|XVII|XVIII|XIX|XX|XXI|XXII|XXIII|XXIV|XXV|XXVI|XXVII|XXVIII|XXIX|XXX|XXXI|XXXII|XXXIII|XXXIV|XXXV|XXXVI|XXXVII|XXXVIII|XXXIX|XL)\n/", "\n\n\n## $1 \n\n", $resposta);
    $resposta =  preg_replace("/\n([0-9]{1,3})( -| –|–\n)(| )(.[A-Z ÇÃÊÕÁÉÍÓÚÀÔÂÊ\,\-!.?-“”]{1,380})\n/", "\n\n\n# $1 - $4\n\n", $resposta);
    $resposta =  preg_replace("/\n(.[A-Z ÇÃÊÕÁÉÍÓÚÀÔÂÊ!.?,\-\–\”\“]{1,380})\n/", "\n\n\n# $1 \n\n", $resposta);
    $resposta =  preg_replace("/\n([A-Z0-9 ÇÃÊÕÁÉÍÓÚÀÔÂÊ]{1,380})\n/", "\n\n\n# $1 \n\n", $resposta);



    // Detectar Citações
    $resposta =  preg_replace("/\nEspírito:(.[\wÀ-ú.!?º–—\-, '“’“”:;\/\(\)]*)/", "\n\n\n#fonte $1\n\n", $resposta);

    // Numero de páginas
    $resposta =  preg_replace("/\n[0-9]{1,4}\n/", "\n", $resposta);
    $resposta =  preg_replace("/\n- [0-9]{1,4} -\n/", "\n", $resposta);

    // Colocar fonte em Uberaba
    $resposta =  preg_replace("/(\n|\n  |\n)\((Aracaju|São Paulo|Salvador|Uberaba|Pedro Leopoldo|Araras|Araraquara)(\, [0-9]{1,3} de )/", "\n\n#fonte ($2 $3 ", $resposta);
    $resposta =  preg_replace("/(\n|\n  |\n)(Santo André|São Paulo|Salvador|Uberaba|Pedro Leopoldo|Araras|Araraquara)(\, [0-9]{1,3} de )/", "\n\n#fonte $2 $3 ", $resposta);





    // Citações bíblicas
    //$resposta =  preg_replace("/\n\((MARCOS|Mateus|ROMANOS|João)/", " - ($1", $resposta);
    //$resposta =  preg_replace("/\n“(.[\wÀ-ú.!?º–—\-, '“’“”:;\/\(\)]*)(\n|)(.[\wÀ-ú.!?º–—\-, '“’“”:;\/\(\)]*)(|\n)(.[\wÀ-ú.!?º–—\-, '“’“”:;\/\(\)]*)(Paulo|Jesus)/", "\n#cite “$1 $3 $5 $6", $resposta);


    $resposta = str_replace('◆◆◆', $br.'***'.$br, $resposta);
    $resposta = str_replace('-0-', $br.'***'.$br, $resposta);
    $resposta = str_replace('- o -', $br.'***'.$br, $resposta);




    $antes =  ['deulhe',  'possivel', 'abrotanóide', 'abutilóide', 'acantóide', 'acantozóide', 'acaróide', 'acha-de-armas', 'açotéia', 'acroléico', 'actéia', 'actinóide', 'açúcar-de-madeira', 'acutibóia', 'acutimbóia', 'adenóide', 'aeróide', 'aftóide', 'agatéia', 'agatóide', 'agéia', 'agnostozóico', 'água-de-força', 'água-de-lume', 'água-de-mesa', 'água-de-végeto', 'agüentador', 'agüista', 'aiúba', 'ajudante-de-campo', 'ajudante-de-ordens', 'alantóide', 'albóio', 'albuminóide', 'alcaguete', 'alcalino-gasoso', 'alcalinoterroso', 'alcalóide', 'alcatéia', 'aléia', 'alféia', 'alfinete-de-ama', 'algodão-das-laranjeiras', 'algodão-das-oliveiras', 'algodão-de-vidro', 'algodão-em-rama', 'algóide', 'aliluréia', 'alisfenóide', 'alma-do-padeiro', 'almécega-do-brasil', 'almorróida', 'alocróico', 'altéia', 'altiloqüência', 'altiloqüente', 'ama-de-leite', 'amaltéia', 'ambigüidade', 'ambigüifloro', 'amebóide', 'amebóides', 'amenorréia', 'amenorréico', 'amiantóide', 'amibóide', 'amibóides', 'amigo-da-onça', 'amilóide', 'amixorréia', 'amniorréia', 'amniorréico', 'amonóide', 'amonóides', 'amoréia', 'anapnóico', 'anarcossindicalista', 'anarréia', 'anarréico', 'ancilóide', 'anciróide', 'andracnéia', 'andréia', 'andrenóide', 'androginóide', 'andróide', 'anecóico', 'anepiplóico', 'aneróide', 'aneuplóide', 'anfibolóide', 'angu-de-caroço', 'angüicida', 'angüicomado', 'angüídeo', 'angüiforme', 'angüígena', 'angüilária', 'angüiliforme', 'anguilóide', 'angüilulado', 'angüina', 'angüinha', 'angüissáurio', 'angüite', 'angüivípera', 'anjo-da-guarda', 'anoléico', 'anteróide', 'anterozóide', 'antestréia', 'anti-heróico', 'anti-rábico', 'anti-racional', 'anti-racionalismo', 'anti-racionalista', 'anti-racismo', 'anti-racista', 'anti-raquítico', 'anti-real', 'anti-realismo', 'anti-realista', 'anti-reflexo', 'anti-reformismo', 'anti-reformista', 'anti-regiões', 'anti-regionalista', 'anti-regionalização', 'anti-regulamentar', 'anti-religioso', 'anti-republicana', 'anti-republicanismo', 'anti-republicano', 'anti-ressonância', 'anti-reumático', 'anti-reumatismal', 'anti-revisionismo', 'anti-revisionista', 'anti-revolução', 'anti-revolucionária', 'anti-revolucionário', 'anti-roubo', 'anti-rugas', 'anti-salazarista', 'anti-sátira', 'anti-semita', 'anti-semítico', 'anti-semitismo', 'anti-sepsia', 'anti-sepsiador', 'anti-sepsiar', 'anti-séptico', 'anti-sezonático', 'anti-sialagogo', 'anti-siálico', 'anti-sida', 'anti-sifilítico', 'anti-sigma', 'anti-simbólico', 'anti-sinodal', 'anti-sísmico', 'anti-sistema', 'anti-social', 'anti-socialismo', 'anti-socialista', 'anti-sociável', 'anti-sofista', 'anti-soro', 'anti-soviético', 'anti-submarino', 'anti-subversão', 'anti-sudoral', 'anti-sudorífico', 'antidiarréico', 'antidispnéico', 'antigüidade', 'antiiberismo', 'antiiberista', 'antiictérico', 'antiitérico', 'antiimigração', 'antiimperialismo', 'antiimperialista', 'antiincêndio', 'antiindonésio', 'antiindustrial', 'antiinfalibilismo', 'antiinflacionista', 'antiinflamatório', 'antiiraquiano', 'antiislâmico', 'antiisomorfismo', 'antiisraelita', 'antracóide', 'antropóide', 'antropozóico', 'apnéia', 'apnéico', 'aporréia', 'apuléia', 'aquéia', 'aqüense', 'aqüicaldense', 'aqüícola', 'aqüicultor', 'aqüicultura', 'aqüífero', 'aqüifoliácea', 'aqüifólio', 'aqüilégia', 'aqüilégio', 'aquiléia', 'aquiléico', 'aqüíparo', 'aqüista', 'arabóia', 'aracnóide', 'araçóia', 'araméia', 'ararabóia', 'ararambóia', 'arazóia', 'arco-da-aliança', 'arco-da-chuva', 'arco-de-deus', 'arcorréia', 'arcorréico', 'aréia', 'argilóide', 'argüente', 'argüição', 'argüido', 'argüidor', 'argüir', 'argüitivo', 'aritenóide', 'arqueozóico', 'arqueozóico', 'arqui-rabino', 'arqui-rival', 'arqui-rivalidade', 'arqui-sacerdote', 'arqui-são', 'arqui-sátrapa', 'arqui-secular', 'arqui-senescal', 'arqui-sinagoga', 'arqui-sistro', 'arqui-sofista', 'arquiinimigo', 'arquiirmandade', 'arréico', 'arrotéia', 'arroz-de-cuxá', 'arruda-dos-muros', 'árvore-da-vida', 'asbestóide', 'asplenióide', 'assembléia', 'assembléia-do-diabo', 'assembléia-geral', 'astartéia', 'asteróide', 'astidaméia', 'astragalóide', 'astrapéia', 'astréia', 'astróide', 'ataléia', 'atéia', 'atlóide', 'atrôo', 'auto-abastecer', 'auto-acusação', 'auto-adesivo', 'auto-administração', 'auto-administrar', 'auto-administrável', 'auto-admiração', 'auto-ajuda', 'auto-análise', 'auto-aplicável', 'auto-avaliação', 'auto-de-fé', 'auto-educação', 'auto-educativo', 'auto-elogio', 'auto-emprego', 'auto-endireitável', 'auto-escada', 'auto-escola', 'auto-estima', 'auto-estrada', 'auto-excitação', 'auto-excitar', 'auto-excluir', 'auto-executável', 'auto-imagem', 'auto-imposição', 'auto-imposto', 'auto-imune', 'auto-imunidade', 'auto-imunização', 'auto-inculpação', 'auto-indução', 'auto-indulgência', 'auto-indulgente', 'auto-intitulado', 'auto-intoxicação', 'auto-rádio', 'auto-radiografia', 'auto-radiográfico', 'auto-referencial', 'auto-reflexão', 'auto-regulação', 'auto-regulador', 'auto-retrato', 'auto-satisfação', 'auto-serviço', 'auto-suficiência', 'auto-suficiente', 'auto-sugestão', 'auto-sugestionar', 'auto-sugestionável', 'auto-suspender', 'auto-suspenso', 'auto-sustentável', 'axifóide', 'axóide', 'azeite-de-cheiro', 'azeite-de-pau', 'azóico', 'azotorréico', 'azulóio', 'baba-de-camelo', 'baba-de-moça', 'bairro-de-lata', 'baiúca', 'balanóide', 'balanorréico', 'balão-de-ensaio', 'balsaméia', 'bálsamo-do-canadá', 'bálsamo-tranqüilo', 'balsamóide', 'banabóia', 'bangüezeiro', 'barba-de-baleia', 'barca-de-ouro', 'barriga-de-bicho', 'barriga-de-freira', 'basiopinacóide', 'basipinacóide', 'batracóide', 'beijo-de-moça', 'belemnóide', 'belonóide', 'benzóico', 'beróide', 'betóia', 'bibliorréia', 'bibliorréico', 'bicha-de-rabear', 'bicha-de-sete-cabeças', 'bicho-de-sete-cabeças', 'bicho-do-buraco', 'bicho-do-mato', 'bicho-do-ouvido', 'bico-de-gás', 'bico-de-gavião', 'bico-de-mocho', 'bico-de-obra', 'bico-de-pato', 'bife-de-caneca', 'bilhete-de-identidade', 'bilhete-de-visita', 'bilíngüe', 'bilingüismo', 'biocolóide', 'bioflavonóide', 'bissóide', 'biungüiculado', 'blastóides', 'blenorréia', 'blenorréico', 'boca-de-favas', 'boca-de-fogo', 'boca-de-incêndio', 'boca-de-sino', 'boca-de-siri', 'bóia', 'bóia-fria', 'boioçubóia', 'boiúna', 'boiúno', 'bola-ao-cesto', 'boléia', 'bom-de-bico', 'bota-de-elástico', 'botrióide', 'braço-de-armas', 'braço-de-ferro', 'bradipnéia', 'bradipnéico', 'branco-de-baleia', 'braquióide', 'braquipinacóide', 'braquipnéia', 'braquipnéico', 'brevilíngüe', 'broncorréia', 'broncorréico', 'bubonóide', 'cabeça-de-abóbora', 'cabeça-de-alho-chocho', 'cabeça-de-asno', 'cabeça-de-avelã', 'cabeça-de-burro', 'cabeça-de-carneiro', 'cabeça-de-cartaz', 'cabeça-de-casal', 'cabeça-de-cavalo', 'cabeça-de-lista', 'cabeça-de-motim', 'cabeça-de-pau', 'cabeça-de-ponte', 'cabeça-de-porco', 'cabeça-de-secção', 'cabeça-de-série', 'cabeça-de-tremoço', 'cabeça-de-turco', 'cabeça-de-vento', 'cabeça-no-ar', 'cabo-de-esquadra', 'cabo-de-guerra', 'cacabóia', 'cactóide', 'caféico', 'caixa-de-ar', 'caixa-de-música', 'caixa-de-óculos', 'caixa-de-ressonância', 'caixa-de-rufo', 'caixa-dos-pirolitos', 'calamóide', 'calcóide', 'caldéia', 'câmara-de-ar', 'caméia', 'caminho-de-ferro', 'camisa-de-força', 'camisa-de-forças', 'camisa-de-onze-varas', 'camisa-de-vênus', 'camisa-do-pano', 'cana-de-roca', 'canal-da-areia', 'cananéia', 'cancróide', 'canforóide', 'canto-de-cisne', 'canto-do-cisne', 'capa-de-chuva', 'capitão-de-bandeira', 'capitão-de-corveta', 'capitão-de-fragata', 'capitão-de-mar-e-guerra', 'capróico', 'cara-de-pau', 'carcinóide', 'cardióide', 'carne-de-sol', 'carotenóide', 'carréia', 'carreira-de-tiro', 'carta-de-prego', 'cartão-de-visita', 'casca-de-noz', 'catangüera', 'catenóide', 'catesbéia', 'cavalo-de-batalha', 'cavalo-de-frisa', 'cavalo-do-cão', 'cefaléia', 'cefalóide', 'celidéia', 'celulóide', 'Cenozóico', 'centilíngüe', 'centopéia', 'centro-de-mesa', 'ceratóide', 'cerebróide', 'ceróide', 'cestóide', 'céu-da-boca', 'chacóina', 'changüi', 'chapéu-de-chuva', 'chapéu-de-sol', 'chefe-de-fila', 'chirimóia', 'ciamóide', 'cianóide', 'ciatóide', 'cibéia', 'ciclóide', 'cicnóide', 'cilindróide', 'cinqüenta', 'cinqüentão', 'cinqüentavo', 'cinqüentenário', 'circéia', 'cirenéia', 'cirróide', 'cirsóide', 'cissóide', 'cisticercóide', 'cistiocercóide', 'cistióide', 'cistóide', 'cistorréia', 'cistorréia', 'citóide', 'clarabóia', 'clinóide', 'clinopinacóide', 'co-acusado', 'co-administração', 'co-administrador', 'co-administradora', 'co-administrar', 'co-aluno', 'co-apóstolo', 'co-argüida', 'co-argüido', 'co-arrendador', 'co-arrendamento', 'co-arrendar', 'co-arrendatária', 'co-arrendatário', 'co-associado', 'co-autor', 'co-autora', 'co-autoria', 'co-credor', 'co-credora', 'co-criador', 'co-criadora', 'co-delinqüência', 'co-delinqüente', 'co-delinqüir', 'co-demandante', 'co-demandista', 'co-descobridor', 'co-detentor', 'co-devedor', 'co-devedora', 'co-dialecto', 'co-dialeto', 'co-direção', 'co-directora', 'co-diretor', 'co-dirigir', 'co-dominância', 'co-dominante', 'co-donatário', 'co-editar', 'co-eleitor', 'co-eremita', 'co-esposa', 'co-esposo', 'co-eternidade', 'co-eterno', 'co-evangelista', 'co-fator', 'co-factor', 'co-fiador', 'co-fiadora', 'co-financiado', 'co-financiador', 'co-financiadora', 'co-financiamento', 'co-financiar', 'co-fundador', 'co-gerência', 'co-gerente', 'co-gerir', 'co-gestão', 'co-igual', 'co-incineração', 'co-incineradora', 'co-incinerar', 'co-inquilino', 'co-interessado', 'co-latitude', 'co-legado', 'co-legatária', 'co-legatário', 'co-legislativo', 'co-leitor', 'co-licitante', 'co-litigação', 'co-litigante', 'co-litigar', 'co-logaritmo', 'co-mediador', 'co-obrigado', 'co-obrigar', 'co-parceiro', 'co-participação', 'co-participante', 'co-participar', 'co-patrocinador', 'co-piloto', 'co-presidência', 'co-presidente', 'co-principado', 'co-príncipe', 'co-procurador', 'co-produção', 'co-produtor', 'co-produtora', 'co-produzir', 'co-propriedade', 'co-proprietária', 'co-proprietário', 'co-protetor', 'co-ré', 'co-redator', 'co-redenção', 'co-redentor', 'co-referência', 'co-referente', 'co-regência', 'co-responsabilidade', 'co-responsabilização', 'co-responsabilizar', 'co-responsável', 'co-réu', 'co-secante', 'co-seno', 'co-signatária', 'co-signatário', 'co-tangente', 'co-texto', 'co-tutela', 'co-tutor', 'co-tutora', 'co-utente', 'co-variante', 'co-vendedor', 'co-vidente', 'coanóide', 'cóia', 'cóio', 'colete-de-forças', 'colméia', 'colóide', 'colorréico', 'combóia', 'combóio', 'comida-de-urso', 'conchóide', 'concóide', 'condilóide', 'condróide', 'conóide', 'conquilióide', 'consangüíneo', 'consangüinidade', 'conseqüência', 'conseqüencial', 'conseqüente', 'conseqüentemente', 'contigüidade', 'conto-da-carochinha', 'conto-do-vigário', 'contra-assembléia', 'contra-édito', 'contra-emboscada', 'contra-emergentes', 'contra-erva', 'contra-escarpa', 'contra-escritura', 'contra-espionagem', 'contra-estai', 'contra-estais', 'contra-estimulação', 'contra-estimulação', 'contra-estimulante', 'contra-estimular', 'contra-estimulismo', 'contra-estimulista', 'contra-estímulo', 'contra-indicação', 'contra-indicação', 'contra-indicado', 'contra-indicar', 'contra-informação', 'contra-informar', 'contra-interpelação', 'contra-interrogatório', 'contra-ofensiva', 'contra-oferta', 'contra-oitava', 'contra-ordem', 'contra-ordenação', 'contra-ordenacional', 'contra-ordenar', 'contra-rampa', 'contra-rancho', 'contra-rapante', 'contra-rapantes', 'contra-regra', 'contra-regulador', 'contra-relógio', 'contra-reparo', 'contra-réplica', 'contra-repto', 'contra-resposta', 'contra-retábulo', 'contra-revolta', 'contra-revolução', 'contra-revolucionar', 'contra-revolucionária', 'contra-revolucionário', 'contra-roda', 'contra-rotura', 'contra-ruptura', 'contra-safra', 'contra-seguro', 'contra-selar', 'contra-selo', 'contra-senha', 'contra-senso', 'contra-significação', 'contra-sinal', 'contra-sujeito', 'contraescota', 'contranatura', 'convolvulóide', 'coqueluchóide', 'cor-de-laranja', 'cor-de-vinho', 'coracóide', 'coralóide', 'coréia', 'coréico', 'corióide', 'coróide', 'coroidéia', 'coronóide', 'corpo-a-corpo', 'corregente', 'corticóide', 'corticosteróide', 'corvéia', 'cotilóide', 'couve-de-sabóia', 'cova-do-ladrão', 'cranióide', 'craniorréico', 'cravagem-do-centeio', 'cretinóide', 'cricóide', 'crinóide', 'crioceróide', 'criptozóico', 'crisopéia', 'cristalóide', 'criticóide', 'cróia', 'crotalóide', 'ctenóide', 'cubóide', 'cuiúba', 'cujubibóia', 'cum-qüíbus', 'curral-de-trapiche', 'cururubóia', 'dacrioblenorréia', 'dacrióide', 'dacriorréia', 'dacriorréico', 'dactilóide', 'dactilozóide', 'datilozóide', 'dança-de-são-vito', 'déia', 'delfinóide', 'delinqüência', 'delinqüencial', 'delinqüente', 'delinqüir', 'deliqüescência', 'deliqüescente', 'deliqüescer', 'deltóide', 'dendróide', 'dente-de-coelho', 'dentes-de-lobo', 'dentes-de-serra', 'dermatóide', 'dermatorréico', 'dermóide', 'desenjôo', 'desensangüentar', 'desfreqüentado', 'desfreqüentar', 'desmilingüido', 'desmóide', 'desoxirribonucléico', 'dia-a-dia', 'diamantóide', 'diapnéia', 'diapnóico', 'diarréia', 'diarréico', 'dicróico', 'dióico', 'dionéia', 'diplóico', 'diplóide', 'dipnóico', 'discóide', 'dismenorréia', 'dismenorréico', 'dispnéia', 'dispnéico', 'dolicóide', 'dorotéia', 'dragéia', 'dragontéia', 'dulcinéia', 'ecoeficiência', 'ecóico', 'ecotaxa', 'edeoblenorréia', 'edrioasteróides', 'egéia', 'elefantóide', 'eletroóptica', 'electroóptica', 'eletroóptico', 'electroóptico', 'elipsóide', 'elitróide', 'elitrorréia', 'eloqüência', 'eloqüente', 'embrióide', 'encefalóide', 'endorréico', 'enjôo', 'ensangüentado', 'ensangüentar', 'enterozóico', 'enxadréia', 'enzóico', 'eôo', 'Eozóico', 'epiciclóide', 'epicuréia', 'epidermóide', 'epigéico', 'epileptóide', 'epiplóico', 'epiquéia', 'epitelióide', 'epizóico', 'epopéia', 'epopéico', 'eqüestre', 'eqüevo', 'eqüiangular', 'eqüiângulo', 'equícola', 'equidade', 'eqüidade', 'equídeo', 'eqüidiferença', 'eqüidiferente', 'eqüidilatado', 'eqüidistância', 'eqüidistante', 'eqüidistar', 'equífero', 'eqüigranular', 'eqüilateral', 'equilátero', 'eqüimolecular', 'eqüimolecularidade', 'eqüimultíplice', 'eqüimúltiplo', 'equino', 'equinóide', 'Equinóides', 'equióide', 'eqüipendência', 'eqüipendente', 'eqüipolência', 'eqüipolente', 'eqüiponderância', 'eqüiponderante', 'eqüiponderar', 'eqüipotencial', 'eqüiprobabilismo', 'eqüissetácea', 'eqüisseto', 'eqüíssimo', 'eqüissonância', 'eqüissonante', 'eqüíssono', 'eqüitativo', 'eqüivalve', 'eritemóide', 'eritréia', 'eritróide', 'esborôo', 'escafóide', 'escarlatinóide', 'escorpióide', 'esfenóide', 'esferóide', 'espermatorréia', 'espermatorréico', 'espermatozóide', 'espiróide', 'esplenóide', 'espongióide', 'espuma-do-mar', 'esquistóide', 'esquizóide', 'estaminóide', 'esteatorréia', 'esteleróide', 'esteróide', 'estilóide', 'estóica', 'estóico', 'estréia', 'estróina', 'estrongilóide', 'etanodióico', 'etanóico', 'etmóide', 'etnodicéia', 'etopéia', 'eubóico', 'eunucóide', 'euplóide', 'eupnéia', 'eupnéico', 'européia', 'exeqüência', 'exeqüendo', 'exeqüente', 'exeqüibilidade', 'exeqüível', 'exigüidade', 'exigüificar', 'exorréico', 'extra-escolar', 'extra-estatutário', 'extra-europeu', 'extra-ocular', 'extra-oficial', 'extra-oficialmente', 'extra-orgânico', 'extra-regimental', 'extra-regulamentar', 'extra-secular', 'extra-sensível', 'extra-sensorial', 'extra-sensorialidade', 'extra-sístole', 'extra-sistólico', 'extra-urbano', 'extra-uterino', 'faca-de-mato', 'facanéia', 'facóide', 'factóide', 'falaciloqüente', 'falóide', 'Fanerozóico', 'farinha-de-pau', 'fariséia', 'farmacopéia', 'fascistóide', 'fato-de-banho', 'fato-de-macaco', 'fato-de-saia-e-casaco', 'fato-de-treino', 'febre-de-malta', 'febre-dos-fenos', 'febre-dos-três-dias', 'fecalóide', 'feculóide', 'feiúra', 'feldspatóide', 'ferro-de-engomar', 'ferro-de-romã', 'ferropéia', 'fezes-de-ouro', 'fibróide', 'ficóide', 'filho-da-terra', 'filho-de-parida', 'filistéia', 'filóide', 'filotraquéia', 'fim-de-semana', 'fimatóide', 'fio-de-prumo', 'fios-de-ovos', 'fiscal-de-linha', 'fisóide', 'fitóide', 'flavonóide', 'flictenóide', 'flor-de-enxofre', 'focinho-de-tenca', 'fogo-de-artifício', 'fogo-de-bengala', 'fogo-de-santelmo', 'fogo-de-santo-antão', 'fogo-de-vista', 'fogo-do-ar', 'fóia', 'fóide', 'fóio', 'folha-de-flandres', 'folhos-de-sinhá', 'fora-da-lei', 'fora-de-jogo', 'fradinho-da-mão-furada', 'fradinho-de-mão-furada', 'frente-a-frente', 'freqüência', 'freqüencímetro', 'freqüentação', 'freqüentador', 'freqüentar', 'freqüentativo', 'freqüentativo', 'freqüente', 'frutos-do-mar', 'fucóide', 'fula-de-gabu', 'funarióide', 'furcróia', 'fusóide', 'gabróico', 'gadóide', 'gaibéia', 'gaita-de-beiços', 'gaita-de-foles', 'gaiúta', 'galactóide', 'galactorréia', 'galactorréico', 'galiléia', 'gamozóide', 'ganóide', 'gás-dos-pântanos', 'gaspóia', 'gastrepiplóico', 'gastroepiplóico', 'gastrorréia', 'gastrorréico', 'gastrozóide', 'geléia', 'geográfico-lingüístico', 'geóide', 'gesso-de-paris', 'gigantéia', 'glenóide', 'gliptoprotéico', 'glossóide', 'glucocorticóide', 'gogóia', 'gonorréia', 'gonorréico', 'gonozóide', 'grafióide', 'graforréia', 'graforréico', 'gragéia', 'grajéia', 'grandiloqüência', 'grandiloqüente', 'granitóide', 'granjéia', 'grapsóide', 'gratéia', 'grecóide', 'gróia', 'grosso-de-nápoles', 'grupóide', 'guarda-de-corpo', 'guarda-jóias', 'guinéia', 'hacanéia', 'halóide', 'haplóide', 'hebréia', 'helicóide', 'helmintóide', 'hematóide', 'hemisferóide', 'hemitritéia', 'hemóide', 'hemoptóico', 'hemorróida', 'hemorróide', 'hemorróides', 'hepatorréico', 'heróico', 'heróide', 'heteróide', 'hialóide', 'hidatóide', 'hidróide', 'hidrorréia', 'hidrorréico', 'hilozóico', 'himenóide', 'hióide', 'hiperbolóide', 'hipermenorréia', 'hipnóide', 'hipociclóide', 'hipogéico', 'hipozóico', 'histerorréico', 'holoturióide', 'holozóico', 'homalóide', 'homeozóico', 'homóide', 'humanóide', 'icteróide', 'ictióide', 'idéia', 'idolopéia', 'ilíquido', 'inconseqüência', 'inconseqüente', 'incréia', 'ineqüiângulo', 'ineqüilateral', 'ineqüilátero', 'ineqüípede', 'ineqüitativo', 'ineqüivalve', 'ineqüivocado', 'inexeqüibilidade', 'inexeqüível', 'infanto-juvenil', 'infoalfabetização', 'infoexcluído', 'infoexclusão', 'infra-escapular', 'infra-escrito', 'infra-estrutura', 'infra-estruturação', 'infra-estruturado', 'infra-estrutural', 'infra-oitava', 'infra-orbitário', 'infra-renal', 'infra-som', 'infraescavação', 'infreqüência', 'infreqüentado', 'infreqüente', 'iniqüidade', 'intra-específico', 'intra-ocular', 'intra-orgânico', 'intra-ósseo', 'intra-raquidiano', 'intra-secular', 'intra-sinovial', 'intra-uterino', 'intranqüilidade', 'intranqüilizador', 'intranqüilo', 'intróito', 'ipoméia', 'ipsilóide', 'isocolóide', 'jabutibóia', 'jacobéia', 'jaquiranabóia', 'jardim-de-infância', 'jaspóide', 'jequitiranabóia', 'jibóia', 'jitiranabóia', 'jóia', 'jóina', 'jubéia', 'juiz-de-campo', 'juiz-de-linha', 'juruparibóia', 'lambdóide', 'lambisgóia', 'lângüido', 'leite-de-cal', 'lepidóide', 'lepóide', 'leréia', 'leucorréia', 'leucorréico', 'librorréico', 'limpa-pára-brisa', 'limpa-pára-brisas', 'linfóide', 'língua-de-gato', 'língua-de-sogra', 'língua-de-trapos', 'língua-de-veado', 'línguas-de-gato', 'lingüiça', 'lingüicida', 'lingüicídio', 'lingüiforme', 'lingüista', 'linha-de-água', 'linoléico', 'lipóide', 'liquefacção', 'liquefação', 'liquefativo', 'liqüefazer', 'liquefeito', 'liqueficável', 'liquenóide', 'liqüescente', 'liqüescer', 'liquidação', 'liquidado', 'liquidador', 'liqüidâmbar', 'liqüidando', 'liqüidar', 'liquidatário', 'liquidável', 'liquidez', 'liquidificação', 'liquidificador', 'liquidificante', 'liqüidificar', 'liquidificável', 'líquido', 'lirióide', 'litóide', 'logorréia', 'logorréico', 'lóio', 'lóio-de-jardim', 'lóio-do-jardim', 'lombricóide', 'longinqüidade', 'loqüela', 'loquiorréico', 'lua-de-mel', 'lumbricóide', 'mabéia', 'mabóia', 'maçã-de-adão', 'macozóide', 'macro-jê', 'macro-tupi', 'macropinacóide', 'macropnéico', 'mãe-de-aluguer', 'mãe-de-santo', 'magnetóide', 'maléico', 'manangüera', 'mandigüera', 'manga-de-alpaca', 'manga-de-eixo', 'maniqüera', 'mão-de-barca', 'mão-de-judas', 'mão-de-obra', 'maoísmo', 'maoísta', 'marca-de-judas', 'marco-de-colónia', 'maria-da-fonte', 'maria-das-pernas-compridas', 'marido-de-bolas', 'marmita-de-gigante', 'mastóide', 'meadinha-de-ouro', 'medorréia', 'medusóide', 'meia-de-leite', 'melopéia', 'melopéico', 'menina-de-cinco-olhos', 'menina-do-olho', 'meniscóide', 'menorréia', 'menorréico', 'merozóito', 'mesa-de-cabeceira', 'mesinha-de-cabeceira', 'mesogléia', 'Mesozóico', 'mestre-de-armas', 'mestre-de-cerimônias', 'mestre-de-obras', 'metalóide', 'metanóia', 'metazóico', 'meteoróide', 'metrorréia', 'metrorréico', 'micetóide', 'microorganismo', 'mielóide', 'mineralóide', 'mini-autocarro', 'minissérie', 'minissubmarino', 'minivestido', 'minóico', 'mióide', 'mirtóide', 'misonéico', 'mixóide', 'moço-de-forcado', 'móia', 'molibdóide', 'molóide', 'moluscóide', 'mongolóide', 'monóico', 'monóide', 'monotéico', 'monozóico', 'monte-de-vénus', 'montéia', 'moréia', 'morféia', 'morféico', 'morte-em-pé', 'moscas-de-milão', 'mucóide', 'mucuiúba', 'muirajibóia', 'muiúna', 'mujangüê', 'mulher-a-dias', 'multilíngüe', 'multilingüismo', 'muscóide', 'nancéico', 'napéia', 'narcisóide', 'nariz-de-cera', 'nautilóide', 'nectozóide', 'nefelóide', 'nefróide', 'negro-de-fumo', 'negróide', 'nematóide', 'neo-árico', 'neo-ático', 'neo-escolástica', 'neo-escolástico', 'neo-eslavismo', 'neo-estoicismo', 'neo-estóico', 'neo-expressionista', 'neo-idealismo', 'neo-impressionismo', 'neo-impressionista', 'neo-realismo', 'neo-realista', 'neo-republicanismo', 'neo-republicano', 'neo-romântica', 'neo-romântico', 'neo-romantismo', 'neo-socialismo', 'Neozóico', 'neurolingüista', 'neurolingüística', 'neurolingüístico', 'ninféia', 'ninfóide', 'nó-de-adão', 'nóia', 'nucleico', 'nucleóide', 'obliqüidade', 'obovóide', 'obseqüente', 'oco-do-coração', 'odisséia', 'odisséico', 'odontóide', 'oficial-às-ordens', 'ofióide', 'oitavos-de-final', 'oléico', 'olho-de-mosquito', 'olho-de-sogra', 'olho-de-tigre', 'omnilíngue', 'onilíngüe', 'omóide', 'onomatopéia', 'onomatopéico', 'orelhas-de-abade', 'orféico', 'organóide', 'orizóide', 'ornitóide', 'ortopinacóide', 'ortopnéia', 'ortopnóico', 'osteoganóide', 'osteóide', 'otopiorréico', 'otorréia', 'otorréico', 'ovóide', 'pai-de-meninos', 'pai-de-santo', 'pai-de-todos', 'pai-de-velhacos', 'paleozóico', 'palha-de-abade', 'palóio', 'palpos-de-aranha', 'panacéia', 'pangéia', 'pão-de-açúcar', 'pão-de-ló', 'pão-por-Deus', 'papo-de-anjo', 'papo-de-rola', 'pára-água', 'pára-águas', 'pára-brisa', 'pára-brisas', 'pára-choque', 'pára-chuva', 'pára-fogo', 'pára-lama', 'pára-lamas', 'pára-luz', 'pára-quedas', 'pára-quedismo', 'pára-quedista', 'pára-raios', 'pára-sol', 'pára-vento', 'parabolóide', 'paranéia', 'paranéico', 'paranóia', 'paranóica', 'paranóico', 'paranóide', 'parasitóide', 'paratifóide', 'paratireóide', 'paratiróide', 'parvóide', 'passarinho-a-olhar', 'patetóide', 'patuléia', 'pau-a-pique', 'pau-de-cabeleira', 'pau-de-fileira', 'pau-do-ar', 'paz-de-alma', 'pé-de-alferes', 'pé-de-altar', 'pé-de-amigo', 'pé-de-atleta', 'pé-de-banco', 'pé-de-boi', 'pé-de-cabra', 'pé-de-cana', 'pé-de-candeeiro', 'pé-de-cantiga', 'pé-de-cavalo', 'pé-de-chumbo', 'pé-de-dança', 'pé-de-moleque', 'pé-de-pato', 'pé-de-vento', 'pedaço-de-asno', 'pedra-da-lua', 'pedra-das-amazonas', 'pedra-de-afiar', 'pedra-de-águia', 'pedra-de-amolar', 'pedra-de-cevar', 'pedra-de-raio', 'pedra-de-sangue', 'pedra-de-toque', 'pedra-do-ar', 'pedra-do-sol', 'pedrinha-na-boca', 'pegamóide', 'pegmatitóide', 'pegmatóide', 'peito-de-canga', 'peito-de-morte', 'péla', 'pele-de-vinho', 'pêlo', 'penfigóide', 'péra', 'pêra', 'pêra-da-terra', 'pêra-de-arrátel', 'pêra-de-bom-cristão', 'percóide', 'pergamóide', 'perna-de-serra', 'pêro', 'pés-de-lebre', 'petalóide', 'pezizóide', 'piano-dos-pretos', 'pião-das-nicas', 'pigméia', 'pilóia', 'pimelorréico', 'pinacóide', 'pingo-de-tocha', 'pingos-de-ovos', 'pingüim', 'pinho-de-flandres', 'pinóia', 'pinóio', 'piolho-de-cobra', 'piorréia', 'piorréico', 'piraqüera', 'pirenóide', 'piritóide', 'piróide', 'pirréico', 'pitecantropóide', 'pitecóide', 'pitimbóia', 'placóide', 'planetóide', 'platéia', 'platinóide', 'plebéia', 'pleocróico', 'pleurorréia', 'pó-de-arroz', 'pó-de-chipre', 'pó-de-goa', 'pó-de-sapato', 'pó-de-talco', 'polaróide', 'poliantéia', 'policróico', 'poliplóide', 'polipnéia', 'polipnéico', 'polipnóico', 'polipóide', 'politéico', 'politicóide', 'polizóico', 'pomo-de-adão', 'ponta-de-lança', 'pôr-do-sol', 'porfiróide', 'porta-da-rua', 'porta-jóias', 'potéia', 'potréia', 'pré-estréia', 'príncipe-de-gales', 'prismatóide', 'prismóide', 'proctorréico', 'prometéico', 'propanóico', 'propenóico', 'propinqüidade', 'prosopopéia', 'prosopopéico', 'prostatorréico', 'protéico', 'Proterozóico', 'proto-alveitar', 'proto-ária', 'proto-árico', 'proto-estrela', 'proto-evangelho', 'proto-renascimento', 'proto-revolução', 'proto-revolucionário', 'proto-romântico', 'proto-romantismo', 'proto-romboedro', 'proto-sincelo', 'proto-sol', 'proto-solar', 'proto-sulfureto', 'protozóide', 'prozóico', 'pseudo-anemia', 'pseudo-anônimo', 'pseudo-apatite', 'pseudo-apendicite', 'pseudo-apóstolo', 'pseudo-arcaísmo', 'pseudo-aticismo', 'pseudo-ático', 'pseudo-eólico', 'pseudo-eolismo', 'pseudo-escorpião', 'pseudo-escorpionídeo', 'pseudo-esteatite', 'pseudo-etimologia', 'pseudo-etimológico', 'pseudo-eufêmico', 'pseudo-eufemismo', 'pseudo-evangelista', 'pseudo-iônico', 'pseudo-ionismo', 'pseudo-revelação', 'pseudo-sábio', 'pseudo-sínodo', 'psicolingüista', 'psicolingüística', 'psicolingüístico', 'pterigóide', 'pteróide', 'quapóia', 'quarto-de-final', 'quartos-de-final', 'qüeba', 'queijinho-do-céu', 'quelóide', 'qüera', 'qüercíneo', 'qüerqüerno', 'qüerqüetulano', 'qüiba', 'qüididade', 'qüididativo', 'qüindecágono', 'qüindênio', 'qüingentaria', 'qüingentésimo', 'quinoleico', 'qüinquagenário', 'qüinquagésima', 'qüinquagésimo', 'qüinqüeangular', 'qüinqüecapsular', 'qüinqüedentado', 'qüinqüedentado', 'qüinqüedigitado', 'qüinqüefido', 'qüinqüefoliado', 'qüinqüefólio', 'qüinqüegenciano', 'qüinqüelíngüe', 'qüinqüelobado', 'qüinqüenal', 'qüinqüenalidade', 'qüinqüenervado', 'qüinqüênio', 'qüinqüerreme', 'qüinqüevalente', 'qüinqüevalve', 'qüinqüevalvular', 'qüinqüevirado', 'qüinqüeviral', 'qüinqüevirato', 'qüinqüéviro', 'qüinqüídio', 'qüinqüíduo', 'qüintimetatársico', 'qüintuplinérveo', 'rabditóide', 'rabdóide', 'rabo-de-andorinha', 'rabo-de-arraia', 'rabo-de-leque', 'rabo-de-saia', 'rabo-de-tatu', 'ragóide', 'rambóia', 'ranfóide', 'rebôo', 'redargüente', 'redargüição', 'redargüidor', 'redargüir', 'redargüitivo', 'réida', 'relinqüição', 'relinqüimento', 'relinqüir', 'relógio-de-ponto', 'rés-do-chão', 'resina-de-jalapa', 'resinóide', 'retinóide', 'reto-românico', 'reumatóide', 'revôo', 'ribonucléico', 'rinorréia', 'rinorréico', 'ritmopéia', 'ritmopéico', 'rizóide', 'rombóide', 'rosa-de-oiro', 'rosa-de-ouro', 'rosa-dos-ventos', 'roupa-de-franceses', 'sabóia', 'saca-de-carvão', 'sacaróide', 'sacarorréico', 'saco-de-areia', 'saducéia', 'sagüi', 'sagüim', 'sagüiru', 'saída-de-banho', 'saída-de-praia', 'sal-de-azedas', 'sal-de-epsom', 'sal-de-glauber', 'sal-de-júpiter', 'sal-de-saturno', 'sal-de-seldlitz', 'sal-de-vichy', 'sangüento', 'sangüícola', 'sangüinária', 'sangüinarina', 'sanguinário', 'sanguínea', 'sanguíneo', 'sanguinidade', 'sangüinolária', 'sanguinoso', 'saprozóico', 'sarcóide', 'sarcopióide', 'sarigüé', 'sarigüéia', 'seborréia', 'seborréico', 'secantóide', 'selenóide', 'semi-esferóide', 'semi-esferóide', 'semi-racional', 'semi-radiado', 'semi-real', 'semi-reboque', 'semi-rei', 'semi-religioso', 'semi-rígido', 'semi-romano', 'semi-roto', 'semi-sábio', 'semi-sagitado', 'semi-secular', 'semi-sedentário', 'semi-segredo', 'semi-selvagem', 'semi-septenário', 'semi-sepulto', 'semi-silvestre', 'semi-soberania', 'semi-soberano', 'semi-som', 'semi-soma', 'semi-sonora', 'semi-sonoro', 'senóide', 'sentimentalóide', 'sepalóide', 'seqüela', 'seqüência', 'seqüenciação', 'seqüencial', 'seqüenciar', 'seqüente', 'seqüestração', 'seqüestrador', 'seqüestrar', 'seqüestrável', 'seqüestre', 'seqüestro', 'sequóia', 'sericóia', 'sesamóide', 'sialorréia', 'sialorréico', 'sifilóide', 'sifonóide', 'sigmóide', 'siliqüiforme', 'siluróide', 'sinóico', 'sintoxóide', 'sinusóide', 'sobre-endividamento', 'sobreelevar', 'sobreeminência', 'sobreeminente', 'sobreemissão', 'sobreendividar', 'sobreerguer', 'sobreerrogação', 'sobreexaltação', 'sobreexaltar', 'sobreexcedente', 'sobreexceder', 'sobreexcelência', 'sobreexcelente', 'sobreexcitação', 'sobreexcitado', 'sobreexcitante', 'sobreexcitar', 'sobreexploração', 'sobreexpor', 'sobreexposição', 'sobrevôo', 'sociolingüista', 'sociolingüística', 'sociolingüístico', 'sóia', 'sol-de-gata', 'solenóide', 'sopa-de-urso', 'sopinha-de-massa', 'sotéia', 'suaviloqüente', 'subáqüeo', 'subaracnóide', 'subeqüilateral', 'subseqüência', 'subseqüente', 'subungüiculado', 'sulfonaftaléico', 'sulfuróide', 'supra-escapular', 'supra-esternal', 'supra-estrutura', 'supra-excitar', 'supra-occipital', 'supra-ocular', 'supra-orbital', 'supra-orbitário', 'supra-racial', 'supra-racional', 'supra-regional', 'supra-renal', 'supra-renalite', 'supra-sensibilidade', 'supra-sensível', 'supra-sumo', 'suspensóide', 'tablóide', 'taiúva', 'talagóia', 'tangentóide', 'taoísmo', 'taoísta', 'taquipnéia', 'taquipnéico', 'tenióide', 'tênis-de-mesa', 'teodicéia', 'tepalóide', 'termocróico', 'terra-a-terra', 'terra-de-ninguém', 'terra-de-sevilha', 'terra-de-siena', 'testa-de-ferro', 'testa-de-ponte', 'tetéia', 'teteqüera', 'tetraplóide', 'tifóide', 'tigróide', 'tigüera', 'tilacóide', 'timeléia', 'tinta-da-china', 'tipóia', 'tireóide', 'tireoidéia', 'tiro-de-guerra', 'tiróide', 'tirsóide', 'tóino', 'tordéia', 'torrão-de-alicante', 'toucinho-do-céu', 'tourão-do-mato', 'toxicóide', 'toxóide', 'tracóide', 'trairambóia', 'tramóia', 'tranqüilamente', 'tranqüilidade', 'tranqüilização', 'tranqüilizador', 'tranqüilizante', 'tranqüilizar', 'tranqüilo', 'trapezóide', 'traquéia', 'traquéia-artéria', 'traquéico', 'traqueóide', 'traquitóide', 'traumatopnéico', 'tricinqüentenário', 'tricóide', 'tricróico', 'trióico', 'triplóide', 'trocóide', 'tróia', 'tróica', 'tróico', 'troixa-de-ovos', 'tromba-de-boi', 'trombóide', 'trouxa-de-ovos', 'tuberculóide', 'tuberóide', 'tucanabóia', 'tuiúca', 'turbinosfenóide', 'turbinosfenóideo', 'uarurembóia', 'ubiqüidade', 'ubiqüismo', 'ubiqüista', 'ubiqüitário', 'ubiqüitarismo', 'ulceróide', 'ulcóide', 'ultra-esdrúxulo', 'ultra-etimológico', 'ultra-existência', 'ultra-existente', 'ultra-infernal', 'ultra-oceânico', 'ultra-ortodoxo', 'ultra-radical', 'ultra-rápido', 'ultra-reação', 'ultra-reacionária', 'ultra-reacionário', 'ultra-realismo', 'ultra-realista', 'ultra-revolucionária', 'ultra-revolucionário', 'ultra-rigoroso', 'ultra-romântica', 'ultra-romântico', 'ultra-romantismo', 'ultra-romantizar', 'ultra-roxo', 'ultra-secreto', 'ultra-secular', 'ultra-sensível', 'ultra-sofisticado', 'ultra-solar', 'ultra-som', 'ultra-sônico', 'ultra-sonografia', 'ultra-sonográfico', 'ultra-sonógrafo', 'ultra-sonoro', 'ultraterreno', 'umbigo-de-freira', 'ungüentáceo', 'ungüentar', 'ungüentário', 'ungüento', 'ungui', 'ungüiculado', 'ungüífero', 'ungüiforme', 'ungüinoso', 'unha-de-fome', 'unhas-de-fome', 'uréia', 'uréico', 'uretrorréia', 'uretrorréico', 'uretrotrombóide', 'urobenzóico', 'uróide', 'urorréia', 'urorréico', 'vacinóide', 'vaniloqüência', 'vaniloqüente', 'varicelóide', 'variolóide', 'vedóia', 'verbo-de-encher', 'verborréia', 'verborréico', 'vidro-de-cheiro', 'vinho-de-caju', 'vinho-de-cheiro', 'vinho-de-maçã', 'vinho-de-maçãs', 'vinho-de-palma', 'vinte-e-quatro-horas', 'vintém-de-santo-antônio', 'viola-da-terra', 'viola-de-amor', 'viola-de-arame', 'volta-no-meio', 'vôo', 'xantoprotéico', 'xantorréico', 'xifóide', 'xilóide', 'xistóide', 'zé-da-véstia', 'zé-dos-anzóis', 'zebróide', 'zéida', 'zoéia', 'zóico', 'zóide', 'zôo', 'zoofitóide', 'zoogléia', 'zoóide'];
    $depois = ['deu-lhe', 'possível', 'abrotanoide', 'abutiloide', 'acantoide', 'acantozoide', 'acaroide', 'acha de armas', 'açoteia', 'acroleico', 'acteia', 'actinoide', 'açúcar de madeira', 'acutiboia', 'acutimboia', 'adenoide', 'aeroide', 'aftoide', 'agateia', 'agatoide', 'ageia', 'agnostozoico', 'água de força', 'água de lume', 'água de mesa', 'água de végeto', 'aguentador', 'aguista', 'aiuba', 'ajudante de campo', 'ajudante de ordens', 'alantoide', 'alboio', 'albuminoide', 'alcaguete', 'alcalinogasoso', 'alcalinoterroso', 'alcaloide', 'alcateia', 'aleia', 'alfeia', 'alfinete de ama', 'algodão das laranjeiras', 'algodão das oliveiras', 'algodão de vidro', 'algodão em rama', 'algoide', 'alilureia', 'alisfenoide', 'alma do padeiro', 'almécega do brasil', 'almorroida', 'alocroico', 'alteia', 'altiloquência', 'altiloquente', 'ama de leite', 'amalteia', 'ambiguidade', 'ambiguifloro', 'ameboide', 'ameboides', 'amenorreia', 'amenorreico', 'amiantoide', 'amiboide', 'amiboides', 'amigo da onça', 'amiloide', 'amixorreia', 'amniorreia', 'amniorreico', 'amonoide', 'amonoides', 'amoreia', 'anapnoico', 'anarcossindicalista', 'anarreia', 'anarreico', 'anciloide', 'anciroide', 'andracneia', 'andreia', 'andrenoide', 'androginoide', 'androide', 'anecoico', 'anepiploico', 'aneroide', 'aneuploide', 'anfiboloide', 'angu de caroço', 'anguicida', 'anguicomado', 'anguídeo', 'anguiforme', 'anguígena', 'anguilária', 'anguiliforme', 'anguiloide', 'anguilulado', 'anguina', 'anguinha', 'anguissáurio', 'anguite', 'anguivípera', 'anjo da guarda', 'anoleico', 'anteroide', 'anterozoide', 'antestreia', 'anti-heroico', 'antirrábico', 'antirracional', 'antirracionalismo', 'antirracionalista', 'antirracismo', 'antirracista', 'antirraquítico', 'antirreal', 'antirrealismo', 'antirrealista', 'antirreflexo', 'antirreformismo', 'antirreformista', 'antirregiões', 'antirregionalista', 'antirregionalização', 'antirregulamentar', 'antirreligioso', 'antirrepublicana', 'antirrepublicanismo', 'antirrepublicano', 'antirressonância', 'antirreumático', 'antirreumatismal', 'antirrevisionismo', 'antirrevisionista', 'antirrevolução', 'antirrevolucionária', 'antirrevolucionário', 'antirroubo', 'antirrugas', 'antissalazarista', 'antissátira', 'antissemita', 'antissemítico', 'antissemitismo', 'antissepsia', 'antissepsiador', 'antissepsiar', 'antisséptico', 'antissezonático', 'antissialagogo', 'antissiálico', 'antissida', 'antissifilítico', 'antissigma', 'antissimbólico', 'antissinodal', 'antissísmico', 'antissistema', 'antissocial', 'antissocialismo', 'antissocialista', 'antissociável', 'antissofista', 'antissoro', 'antissoviético', 'antissubmarino', 'antissubversão', 'antissudoral', 'antissudorífico', 'antidiarreico', 'antidispneico', 'antiguidade', 'anti-iberismo', 'anti-iberista', 'anti-ictérico', 'anti-itérico', 'anti-imigração', 'anti-imperialismo', 'anti-imperialista', 'anti-incêndio', 'anti-indonésio', 'anti-industrial', 'anti-infalibilismo', 'anti-inflacionista', 'anti-inflamatório', 'anti-iraquiano', 'anti-islâmico', 'anti-isomorfismo', 'anti-israelita', 'antracoide', 'antropoide', 'antropozoico', 'apneia', 'apneico', 'aporreia', 'apuleia', 'aqueia', 'aquense', 'aquicaldense', 'aquícola', 'aquicultor', 'aquicultura', 'aquífero', 'aquifoliácea', 'aquifólio', 'aquilégia', 'aquilégio', 'aquileia', 'aquileico', 'aquíparo', 'aquista', 'araboia', 'aracnoide', 'araçoia', 'arameia', 'araraboia', 'araramboia', 'arazoia', 'arco da aliança', 'arco da chuva', 'arco de Deus', 'arcorreia', 'arcorreico', 'areia', 'argiloide', 'arguente', 'arguição', 'arguido', 'arguidor', 'arguir', 'arguitivo', 'aritenoide', 'arqueozoico', 'arqueozoico', 'arquirrabino', 'arquirrival', 'arquirrivalidade', 'arquissacerdote', 'arquissão', 'arquissátrapa', 'arquissecular', 'arquissenescal', 'arquissinagoga', 'arquissistro', 'arquissofista', 'arqui-inimigo', 'arqui-irmandade', 'arreico', 'arroteia', 'arroz de cuxá', 'arruda dos muros', 'árvore da vida', 'asbestoide', 'asplenioide', 'assembleia', 'assembleia-do-diabo', 'assembleia-geral', 'astarteia', 'asteroide', 'astidameia', 'astragaloide', 'astrapeia', 'astreia', 'astroide', 'ataleia', 'ateia', 'atloide', 'atroo', 'autoabastecer', 'autoacusação', 'autoadesivo', 'autoadministração', 'autoadministrar', 'autoadministrável', 'autoadmiração', 'autoajuda', 'autoanálise', 'autoaplicável', 'autoavaliação', 'auto de fé', 'autoeducação', 'autoeducativo', 'autoelogio', 'autoemprego', 'autoendireitável', 'autoescada', 'autoescola', 'autoestima', 'autoestrada', 'autoexcitação', 'autoexcitar', 'autoexcluir', 'autoexecutável', 'autoimagem', 'autoimposição', 'autoimposto', 'autoimune', 'autoimunidade', 'autoimunização', 'autoinculpação', 'autoindução', 'autoindulgência', 'autoindulgente', 'autointitulado', 'autointoxicação', 'autorrádio', 'autorradiografia', 'autorradiográfico', 'autorreferencial', 'autorreflexão', 'autorregulação', 'autorregulador', 'autorretrato', 'autossatisfação', 'autosserviço', 'autossuficiência', 'autossuficiente', 'autossugestão', 'autossugestionar', 'autossugestionável', 'autossuspender', 'autossuspenso', 'autossustentável', 'axifoide', 'axoide', 'azeite de cheiro', 'azeite de pau', 'azoico', 'azotorreico', 'azuloio', 'baba de camelo', 'baba de moça', 'bairro de lata', 'baiuca', 'balanoide', 'balanorreico', 'balão de ensaio', 'balsameia', 'bálsamo do Canadá', 'bálsamo-tranquilo', 'balsamoide', 'banaboia', 'banguezeiro', 'barba de baleia', 'barca de ouro', 'barriga de bicho', 'barriga de freira', 'basiopinacoide', 'basipinacoide', 'batracoide', 'beijo de moça', 'belemnoide', 'belonoide', 'benzoico', 'beroide', 'betoia', 'bibliorreia', 'bibliorreico', 'bicha de rabear', 'bicha de sete cabeças', 'bicho de sete cabeças', 'bicho do buraco', 'bicho do mato', 'bicho do ouvido', 'bico de gás', 'bico de gavião', 'bico de mocho', 'bico de obra', 'bico de pato', 'bife de caneca', 'bilhete de identidade', 'bilhete de visita', 'bilíngue', 'bilinguismo', 'biocoloide', 'bioflavonoide', 'bissoide', 'biunguiculado', 'blastoides', 'blenorreia', 'blenorreico', 'boca de favas', 'boca de fogo', 'boca de incêndio', 'boca de sino', 'boca de siri', 'boia', 'boia-fria', 'boioçuboia', 'boiuna', 'boiuno', 'bola ao cesto', 'boleia', 'bom de bico', 'bota de elástico', 'botrioide', 'braço de armas', 'braço de ferro', 'bradipneia', 'bradipneico', 'branco de baleia', 'braquioide', 'braquipinacoide', 'braquipneia', 'braquipneico', 'brevilíngue', 'broncorreia', 'broncorreico', 'bubonoide', 'cabeça de abóbora', 'cabeça de alho chocho', 'cabeça de asno', 'cabeça de avelã', 'cabeça de burro', 'cabeça de carneiro', 'cabeça de cartaz', 'cabeça de casal', 'cabeça de cavalo', 'cabeça de lista', 'cabeça de motim', 'cabeça de pau', 'cabeça de ponte', 'cabeça de porco', 'cabeça de secção', 'cabeça de série', 'cabeça de tremoço', 'cabeça de turco', 'cabeça de vento', 'cabeça no ar', 'cabo de esquadra', 'cabo de guerra', 'cacaboia', 'cactoide', 'cafeico', 'caixa de ar', 'caixa de música', 'caixa de óculos', 'caixa de ressonância', 'caixa de rufo', 'caixa dos pirolitos', 'calamoide', 'calcoide', 'caldeia', 'câmara de ar', 'cameia', 'caminho de ferro', 'camisa de força', 'camisa de forças', 'camisa de onze varas', 'camisa de Vênus', 'camisa do pano', 'cana de roca', 'canal da areia', 'cananeia', 'cancroide', 'canforoide', 'canto de cisne', 'canto do cisne', 'capa de chuva', 'capitão de bandeira', 'capitão de corveta', 'capitão de fragata', 'capitão de mar e guerra', 'caproico', 'cara de pau', 'carcinoide', 'cardioide', 'carne de sol', 'carotenoide', 'carreia', 'carreira de tiro', 'carta de prego', 'cartão de visita', 'casca de noz', 'catanguera', 'catenoide', 'catesbeia', 'cavalo de batalha', 'cavalo de frisa', 'cavalo do cão', 'cefaleia', 'cefaloide', 'celideia', 'celuloide', 'Cenozoico', 'centilíngue', 'centopeia', 'centro de mesa', 'ceratoide', 'cerebroide', 'ceroide', 'cestoide', 'céu da boca', 'chacoina', 'changui', 'chapéu de chuva', 'chapéu de sol', 'chefe de fila', 'chirimoia', 'ciamoide', 'cianoide', 'ciatoide', 'cibeia', 'cicloide', 'cicnoide', 'cilindroide', 'cinquenta', 'cinquentão', 'cinquentavo', 'cinquentenário', 'circeia', 'cireneia', 'cirroide', 'cirsoide', 'cissoide', 'cisticercoide', 'cistiocercoide', 'cistioide', 'cistoide', 'cistiorreia', 'cistorreia', 'citoide', 'claraboia', 'clinoide', 'clinopinacoide', 'coacusado', 'coadministração', 'coadministrador', 'coadministradora', 'coadministrar', 'coaluno', 'coapóstolo', 'coarguida', 'coarguido', 'coarrendador', 'coarrendamento', 'coarrendar', 'coarrendatária', 'coarrendatário', 'coassociado', 'coautor', 'coautora', 'coautoria', 'cocredor', 'cocredora', 'cocriador', 'cocriadora', 'codelinquência', 'codelinquente', 'codelinquir', 'codemandante', 'codemandista', 'codescobridor', 'codetentor', 'codevedor', 'codevedora', 'codialeto', 'codialecto', 'codireção', 'codiretora', 'codiretor', 'codirigir', 'codominância', 'codominante', 'codonatário', 'coeditar', 'coeleitor', 'coeremita', 'coesposa', 'coesposo', 'coeternidade', 'coeterno', 'coevangelista', 'cofator', 'cofactor', 'cofiador', 'cofiadora', 'cofinanciado', 'cofinanciador', 'cofinanciadora', 'cofinanciamento', 'cofinanciar', 'cofundador', 'cogerência', 'cogerente', 'cogerir', 'cogestão', 'coigual', 'coincineração', 'coincineradora', 'coincinerar', 'coinquilino', 'cointeressado', 'colatitude', 'colegado', 'colegatária', 'colegatário', 'colegislativo', 'coleitor', 'colicitante', 'colitigação', 'colitigante', 'colitigar', 'cologaritmo', 'comediador', 'coobrigado', 'coobrigar', 'coparceiro', 'coparticipação', 'coparticipante', 'coparticipar', 'copatrocinador', 'copiloto', 'copresidência', 'copresidente', 'coprincipado', 'copríncipe', 'coprocurador', 'coprodução', 'coprodutor', 'coprodutora', 'coproduzir', 'copropriedade', 'coproprietária', 'coproprietário', 'coprotetor', 'corré', 'corredator', 'corredenção', 'corredentor', 'correferência', 'correferente', 'corregência', 'corresponsabilidade', 'corresponsabilização', 'corresponsabilizar', 'corresponsável', 'corréu', 'cossecante', 'cosseno', 'cossignatária', 'cossignatário', 'cotangente', 'cotexto', 'cotutela', 'cotutor', 'cotutora', 'coutente', 'covariante', 'covendedor', 'covidente', 'coanoide', 'coia', 'coio', 'colete de forças', 'colmeia', 'coloide', 'colorreico', 'comboia', 'comboio', 'comida de urso', 'conchoide', 'concoide', 'condiloide', 'condroide', 'conoide', 'conquilioide', 'consanguíneo', 'consanguinidade', 'consequência', 'consequencial', 'consequente', 'consequentemente', 'contiguidade', 'conto da carochinha', 'conto do vigário', 'contra-assembleia', 'contraédito', 'contraemboscada', 'contraemergentes', 'contraerva', 'contraescarpa', 'contraescritura', 'contraespionagem', 'contraestai', 'contraestais', 'contraestimulação', 'contraestimulação', 'contraestimulante', 'contraestimular', 'contraestimulismo', 'contraestimulista', 'contraestímulo', 'contraindicação', 'contraindicação', 'contraindicado', 'contraindicar', 'contrainformação', 'contrainformar', 'contrainterpelação', 'contrainterrogatório', 'contraofensiva', 'contraoferta', 'contraoitava', 'contraordem', 'contraordenação', 'contraordenacional', 'contraordenar', 'contrarrampa', 'contrarrancho', 'contrarrapante', 'contrarrapantes', 'contrarregra', 'contrarregulador', 'contrarrelógio', 'contrarreparo', 'contrarréplica', 'contrarrepto', 'contrarresposta', 'contrarretábulo', 'contrarrevolta', 'contrarrevolução', 'contrarrevolucionar', 'contrarrevolucionária', 'contrarrevolucionário', 'contrarroda', 'contrarrotura', 'contrarruptura', 'contrassafra', 'contrasseguro', 'contrasselar', 'contrasselo', 'contrassenha', 'contrassenso', 'contrassignificação', 'contrassinal', 'contrassujeito', 'contraescota', 'contranatura', 'convolvuloide', 'coqueluchoide', 'cor de laranja', 'cor de vinho', 'coracoide', 'coraloide', 'coreia', 'coreico', 'corioide', 'coroide', 'coroideia', 'coronoide', 'corpo a corpo', 'corregente', 'corticoide', 'corticosteroide', 'corveia', 'cotiloide', 'couve-de-saboia', 'cova do ladrão', 'cranioide', 'craniorreico', 'cravagem do centeio', 'cretinoide', 'cricoide', 'crinoide', 'crioceroide', 'criptozoico', 'crisopeia', 'cristaloide', 'criticoide', 'croia', 'crotaloide', 'ctenoide', 'cuboide', 'cuiuba', 'cujubiboia', 'cum-quíbus', 'curral de trapiche', 'cururuboia', 'dacrioblenorreia', 'dacrioide', 'dacriorreia', 'dacriorreico', 'dactiloide', 'dactilozoide', 'datilozoide', 'dança de São Vito', 'deia', 'delfinoide', 'delinquência', 'delinquencial', 'delinquente', 'delinquir', 'deliquescência', 'deliquescente', 'deliquescer', 'deltoide', 'dendroide', 'dente de coelho', 'dentes de lobo', 'dentes de serra', 'dermatoide', 'dermatorreico', 'dermoide', 'desenjoo', 'desensanguentar', 'desfrequentado', 'desfrequentar', 'desmilinguido', 'desmoide', 'desoxirribonucleico', 'dia a dia', 'diamantoide', 'diapneia', 'diapnoico', 'diarreia', 'diarreico', 'dicroico', 'dioico', 'dioneia', 'diploico', 'diploide', 'dipnoico', 'discoide', 'dismenorreia', 'dismenorreico', 'dispneia', 'dispneico', 'dolicoide', 'doroteia', 'drageia', 'dragonteia', 'dulcineia', 'ecoeficiência', 'ecoico', 'ecotaxa', 'edeoblenorreia', 'edrioasteroides', 'egeia', 'elefantoide', 'eletro-óptica', 'electro-óptica', 'eletro-óptico', 'electro-óptico', 'elipsoide', 'elitroide', 'elitrorreia', 'eloquência', 'eloquente', 'embrioide', 'encefaloide', 'endorreico', 'enjoo', 'ensanguentado', 'ensanguentar', 'enterozoico', 'enxadreia', 'enzoico', 'eoo', 'Eozoico', 'epicicloide', 'epicureia', 'epidermoide', 'epigeico', 'epileptoide', 'epiploico', 'epiqueia', 'epitelioide', 'epizoico', 'epopeia', 'epopeico', 'equestre', 'equevo', 'equiangular', 'equiângulo', 'equícola', 'equidade', 'equídeo', 'equídeos', 'equidiferença', 'equidiferente', 'equidilatado', 'equidistância', 'equidistante', 'equidistar', 'equífero', 'equigranular', 'equilateral', 'equilátero', 'equimolecular', 'equimolecularidade', 'equimultíplice', 'equimúltiplo', 'equino', 'equinoide', 'Equinoides', 'equioide', 'equipendência', 'equipendente', 'equipolência', 'equipolente', 'equiponderância', 'equiponderante', 'equiponderar', 'equipotencial', 'equiprobabilismo', 'equissetácea', 'equisseto', 'equíssimo', 'equissonância', 'equissonante', 'equíssono', 'equitativo', 'equivalve', 'eritemoide', 'eritreia', 'eritroide', 'esboroo', 'escafoide', 'escarlatinoide', 'escorpioide', 'esfenoide', 'esferoide', 'espermatorreia', 'espermatorreico', 'espermatozoide', 'espiroide', 'esplenoide', 'espongioide', 'espuma do mar', 'esquistoide', 'esquizoide', 'estaminoide', 'esteatorreia', 'esteleroide', 'esteroide', 'estiloide', 'estoica', 'estoico', 'estreia', 'estroina', 'estrongiloide', 'etanodioico', 'etanoico', 'etmoide', 'etnodiceia', 'etopeia', 'euboico', 'eunucoide', 'euploide', 'eupneia', 'eupneico', 'europeia', 'exequência', 'exequendo', 'exequente', 'exequibilidade', 'exequível', 'exiguidade', 'exiguificar', 'exorreico', 'extraescolar', 'extraestatutário', 'extraeuropeu', 'extraocular', 'extraoficial', 'extraoficialmente', 'extraorgânico', 'extrarregimental', 'extrarregulamentar', 'extrassecular', 'extrassensível', 'extrassensorial', 'extrassensorialidade', 'extrassístole', 'extrassistólico', 'extraurbano', 'extrauterino', 'faca de mato', 'facaneia', 'facoide', 'factoide', 'falaciloquente', 'faloide', 'Fanerozoico', 'farinha de pau', 'fariseia', 'farmacopeia', 'fascistoide', 'fato de banho', 'fato de macaco', 'fato de saia e casaco', 'fato de treino', 'febre de Malta', 'febre dos fenos', 'febre dos três dias', 'fecaloide', 'feculoide', 'feiura', 'feldspatoide', 'ferro de engomar', 'ferro de romã', 'ferropeia', 'fezes de ouro', 'fibroide', 'ficoide', 'filho da terra', 'filho de parida', 'filisteia', 'filoide', 'filotraqueia', 'fim de semana', 'fimatoide', 'fio de prumo', 'fios de ovos', 'fiscal de linha', 'fisoide', 'fitoide', 'flavonoide', 'flictenoide', 'flor de enxofre', 'focinho de tenca', 'fogo de artifício', 'fogo de Bengala', 'fogo de Santelmo', 'fogo de Santo Antão', 'fogo de vista', 'fogo do ar', 'foia', 'foide', 'foio', 'folha de Flandres', 'folhos de sinhá', 'fora da lei', 'fora de jogo', 'fradinho da mão furada', 'fradinho de mão furada', 'frente a frente', 'frequência', 'frequencímetro', 'frequentação', 'frequentador', 'frequentar', 'frequentativo', 'frequentativo', 'frequente', 'frutos do mar', 'fucoide', 'fula de Gabu', 'funarioide', 'furcroia', 'fusoide', 'gabroico', 'gadoide', 'gaibeia', 'gaita de beiços', 'gaita de foles', 'gaiuta', 'galactoide', 'galactorreia', 'galactorreico', 'galileia', 'gamozoide', 'ganoide', 'gás dos pântanos', 'gaspoia', 'gastrepiploico', 'gastroepiploico', 'gastrorreia', 'gastrorreico', 'gastrozoide', 'geleia', 'geográfico-linguístico', 'geoide', 'gesso de Paris', 'giganteia', 'glenoide', 'gliptoproteico', 'glossoide', 'glucocorticoide', 'gogoia', 'gonorreia', 'gonorreico', 'gonozoide', 'grafioide', 'graforreia', 'graforreico', 'grageia', 'grajeia', 'grandiloquência', 'grandiloquente', 'granitoide', 'granjeia', 'grapsoide', 'grateia', 'grecoide', 'groia', 'grosso de Nápoles', 'grupoide', 'guarda de corpo', 'guarda-joias', 'guineia', 'hacaneia', 'haloide', 'haploide', 'hebreia', 'helicoide', 'helmintoide', 'hematoide', 'hemisferoide', 'hemitriteia', 'hemoide', 'hemoptoico', 'hemorroida', 'hemorroide', 'hemorroides', 'hepatorreico', 'heroico', 'heroide', 'heteroide', 'hialoide', 'hidatoide', 'hidroide', 'hidrorreia', 'hidrorreico', 'hilozoico', 'himenoide', 'hioide', 'hiperboloide', 'hipermenorreia', 'hipnoide', 'hipocicloide', 'hipogeico', 'hipozoico', 'histerorreico', 'holoturioide', 'holozoico', 'homaloide', 'homeozoico', 'homoide', 'humanoide', 'icteroide', 'ictioide', 'ideia', 'idolopeia', 'ilíquido', 'inconsequência', 'inconsequente', 'increia', 'inequiângulo', 'inequilateral', 'inequilátero', 'inequípede', 'inequitativo', 'inequivalve', 'inequivocado', 'inexequibilidade', 'inexequível', 'infantojuvenil', 'infoalfabetização', 'infoexcluído', 'infoexclusão', 'infraescapular', 'infraescrito', 'infraestrutura', 'infraestruturação', 'infraestruturado', 'infraestrutural', 'infraoitava', 'infraorbitário', 'infrarrenal', 'infrassom', 'infraescavação', 'infrequência', 'infrequentado', 'infrequente', 'iniquidade', 'intraespecífico', 'intraocular', 'intraorgânico', 'intraósseo', 'intrarraquidiano', 'intrassecular', 'intrassinovial', 'intrauterino', 'intranquilidade', 'intranquilizador', 'intranquilo', 'introito', 'ipomeia', 'ipsiloide', 'isocoloide', 'jabutiboia', 'jacobeia', 'jaquiranaboia', 'jardim de infância', 'jaspoide', 'jequitiranaboia', 'jiboia', 'jitiranaboia', 'joia', 'joina', 'jubeia', 'juiz de campo', 'juiz de linha', 'jurupariboia', 'lambdoide', 'lambisgoia', 'lânguido', 'leite de cal', 'lepidoide', 'lepoide', 'lereia', 'leucorreia', 'leucorreico', 'librorreico', 'limpa-para-brisa', 'limpa-para-brisas', 'linfoide', 'língua de gato', 'língua de sogra', 'língua de trapos', 'língua de veado', 'línguas de gato', 'linguiça', 'linguicida', 'linguicídio', 'linguiforme', 'linguista', 'linha de água', 'linoleico', 'lipoide', 'liquefação', 'liquefacção', 'liquefativo', 'liquefazer', 'liquefeito', 'liqueficável', 'liquenoide', 'liquescente', 'liquescer', 'liquidação', 'liquidado', 'liquidador', 'liquidâmbar', 'liquidando', 'liquidar', 'liquidatário', 'liquidável', 'liquidez', 'liquidificação', 'liquidificador', 'liquidificante', 'liquidificar', 'liquidificável', 'líquido', 'lirioide', 'litoide', 'logorreia', 'logorreico', 'loio', 'loio-de-jardim', 'loio-do-jardim', 'lombricoide', 'longinquidade', 'loquela', 'loquiorreico', 'lua de mel', 'lumbricoide', 'mabeia', 'maboia', 'maçã de Adão', 'macozoide', 'macrojê', 'macrotupi', 'macropinacoide', 'macropneico', 'mãe de aluguer', 'mãe de santo', 'magnetoide', 'maleico', 'mananguera', 'mandiguera', 'manga de alpaca', 'manga de eixo', 'maniquera', 'mão de barca', 'mão de Judas', 'mão de obra', 'maoismo', 'maoista', 'marca de Judas', 'marco de Colônia', 'maria da fonte', 'maria das pernas compridas', 'marido de bolas', 'marmita de gigante', 'mastoide', 'meadinha de ouro', 'medorreia', 'medusoide', 'meia de leite', 'melopeia', 'melopeico', 'menina de cinco olhos', 'menina do olho', 'meniscoide', 'menorreia', 'menorreico', 'merozoito', 'mesa de cabeceira', 'mesinha de cabeceira', 'mesogleia', 'Mesozoico', 'mestre de armas', 'mestre de cerimônias', 'mestre de obras', 'metaloide', 'metanoia', 'metazoico', 'meteoroide', 'metrorreia', 'metrorreico', 'micetoide', 'micro-organismo', 'mieloide', 'mineraloide', 'miniautocarro', 'minissérie', 'minissubmarino', 'minivestido', 'minoico', 'mioide', 'mirtoide', 'misoneico', 'mixoide', 'moço de forcado', 'moia', 'molibdoide', 'moloide', 'moluscoide', 'mongoloide', 'monoico', 'monoide', 'monoteico', 'monozoico', 'monte de Vénus', 'monteia', 'moreia', 'morfeia', 'morfeico', 'morte em pé', 'moscas de Milão', 'mucoide', 'mucuiuba', 'muirajiboia', 'muiuna', 'mujanguê', 'mulher a dias', 'multilíngue', 'multilinguismo', 'muscoide', 'nanceico', 'napeia', 'narcisoide', 'nariz de cera', 'nautiloide', 'nectozoide', 'nefeloide', 'nefroide', 'negro de fumo', 'negroide', 'nematoide', 'neoárico', 'neoático', 'neoescolástica', 'neoescolástico', 'neoeslavismo', 'neoestoicismo', 'neoestoico', 'neoexpressionista', 'neoidealismo', 'neoimpressionismo', 'neoimpressionista', 'neorrealismo', 'neorrealista', 'neorrepublicanismo', 'neorepublicano', 'neorromântica', 'neorromântico', 'neorromantismo', 'neossocialismo', 'Neozoico', 'neurolinguista', 'neurolinguística', 'neurolinguístico', 'ninfeia', 'ninfoide', 'nó de Adão', 'noia', 'nucleico', 'nucleoide', 'obliquidade', 'obovoide', 'obsequente', 'oco do coração', 'odisseia', 'odisseico', 'odontoide', 'oficial às ordens', 'ofioide', 'oitavos de final', 'oleico', 'olho de mosquito', 'olho de sogra', 'olho de tigre', 'omnilingue', 'onilingue', 'omoide', 'onomatopeia', 'onomatopeico', 'orelhas de abade', 'orfeico', 'organoide', 'orizoide', 'ornitoide', 'ortopinacoide', 'ortopneia', 'ortopnoico', 'osteoganoide', 'osteoide', 'otopiorreico', 'otorreia', 'otorreico', 'ovoide', 'pai de meninos', 'pai de santo', 'pai de todos', 'pai de velhacos', 'paleozoico', 'palha de abade', 'paloio', 'palpos de aranha', 'panaceia', 'Pangeia', 'pão de açúcar', 'pão de ló', 'pão por Deus', 'papo de anjo', 'papo de rola', 'para-água', 'para-águas', 'para-brisa', 'para-brisas', 'para-choque', 'para-chuva', 'para-fogo', 'para-lama', 'para-lamas', 'para-luz', 'para-quedas', 'para-quedismo', 'para-quedista', 'para-raios', 'para-sol', 'para-vento', 'paraboloide', 'paraneia', 'paraneico', 'paranoia', 'paranoica', 'paranoico', 'paranoide', 'parasitoide', 'paratifoide', 'paratireoide', 'paratiroide', 'parvoide', 'passarinho a olhar', 'patetoide', 'patuleia', 'pau a pique', 'pau de cabeleira', 'pau de fileira', 'pau do ar', 'paz de alma', 'pé de alferes', 'pé de altar', 'pé de amigo', 'pé de atleta', 'pé de banco', 'pé de boi', 'pé de cabra', 'pé de cana', 'pé de candeeiro', 'pé de cantiga', 'pé de cavalo', 'pé de chumbo', 'pé de dança', 'pé de moleque', 'pé de pato', 'pé de vento', 'pedaço de asno', 'pedra da lua', 'pedra das amazonas', 'pedra de afiar', 'pedra de águia', 'pedra de amolar', 'pedra de cevar', 'pedra de raio', 'pedra de sangue', 'pedra de toque', 'pedra do ar', 'pedra do sol', 'pedrinha na boca', 'pegamoide', 'pegmatitoide', 'pegmatoide', 'peito de canga', 'peito de morte', 'pela', 'pele de vinho', 'pelo', 'penfigoide', 'pera', 'pera', 'pera-da-terra', 'pera-de-arrátel', 'pera-de-bom-cristão', 'percoide', 'pergamoide', 'perna de serra', 'pero', 'pés de lebre', 'petaloide', 'pezizoide', 'piano dos pretos', 'pião das nicas', 'pigmeia', 'piloia', 'pimelorreico', 'pinacoide', 'pingo de tocha', 'pingos de ovos', 'pinguim', 'pinho de Flandres', 'pinoia', 'pinoio', 'piolho de cobra', 'piorreia', 'piorreico', 'piraquera', 'pirenoide', 'piritoide', 'piroide', 'pirreico', 'pitecantropoide', 'pitecoide', 'pitimboia', 'placoide', 'planetoide', 'plateia', 'platinoide', 'plebeia', 'pleocroico', 'pleurorreia', 'pó de arroz', 'pó de Chipre', 'pó de goa', 'pó de sapato', 'pó de talco', 'polaroide', 'polianteia', 'policroico', 'poliploide', 'polipneia', 'polipneico', 'polipnoico', 'polipoide', 'politeico', 'politicoide', 'polizoico', 'pomo de Adão', 'ponta de lança', 'pôr do sol', 'porfiroide', 'porta da rua', 'porta-joias', 'poteia', 'potreia', 'pré-estreia', 'príncipe de Gales', 'prismatoide', 'prismoide', 'proctorreico', 'prometeico', 'propanoico', 'propenoico', 'propinquidade', 'prosopopeia', 'prosopopeico', 'prostatorreico', 'proteico', 'Proterozoico', 'protoalveitar', 'protoária', 'protoárico', 'protoestrela', 'protoevangelho', 'protorrenascimento', 'protorrevolução', 'protorrevolucionário', 'protorromântico', 'protorromantismo', 'protorromboedro', 'protossincelo', 'protossol', 'protossolar', 'protossulfureto', 'protozoide', 'prozoico', 'pseudoanemia', 'pseudoanônimo', 'pseudoapatite', 'pseudoapendicite', 'pseudoapóstolo', 'pseudoarcaísmo', 'pseudoaticismo', 'pseudoático', 'pseudoeólico', 'pseudoeolismo', 'pseudoescorpião', 'pseudoescorpionídeo', 'pseudoesteatite', 'pseudoetimologia', 'pseudoetimológico', 'pseudoeufêmico', 'pseudoeufemismo', 'pseudoevangelista', 'pseudoiônico', 'pseudoionismo', 'pseudorrevelação', 'pseudossábio', 'pseudossínodo', 'psicolinguista', 'psicolinguística', 'psicolinguístico', 'pterigoide', 'pteroide', 'quapoia', 'quarto de final', 'quartos de final', 'queba', 'queijinho do céu', 'queloide', 'quera', 'quercíneo', 'querquerno', 'querquetulano', 'quiba', 'quididade', 'quididativo', 'quindecágono', 'quindênio', 'quingentaria', 'quingentésimo', 'quinoleico', 'quinquagenário', 'quinquagésima', 'quinquagésimo', 'quinqueangular', 'quinquecapsular', 'quinquedentado', 'quinquedentado', 'quinquedigitado', 'quinquefido', 'quinquefoliado', 'quinquefólio', 'quinquegenciano', 'quinquelíngue', 'quinquelobado', 'quinquenal', 'quinquenalidade', 'quinquenervado', 'quinquênio', 'quinquerreme', 'quinquevalente', 'quinquevalve', 'quinquevalvular', 'quinquevirado', 'quinqueviral', 'quinquevirato', 'quinquéviro', 'quinquídio', 'quinquíduo', 'quintimetatársico', 'quintuplinérveo', 'rabditoide', 'rabdoide', 'rabo de andorinha', 'rabo de arraia', 'rabo de leque', 'rabo de saia', 'rabo de tatu', 'ragoide', 'ramboia', 'ranfoide', 'reboo', 'redarguente', 'redarguição', 'redarguidor', 'redarguir', 'redarguitivo', 'reida', 'relinquição', 'relinquimento', 'relinquir', 'relógio de ponto', 'rés do chão', 'resina de jalapa', 'resinoide', 'retinoide', 'retorromânico', 'reumatoide', 'revoo', 'ribonucleico', 'rinorreia', 'rinorreico', 'ritmopeia', 'ritmopeico', 'rizoide', 'romboide', 'rosa de oiro', 'rosa de ouro', 'rosa dos ventos', 'roupa de franceses', 'saboia', 'saca de carvão', 'sacaroide', 'sacarorreico', 'saco de areia', 'saduceia', 'sagui', 'saguim', 'saguiru', 'saída de banho', 'saída de praia', 'sal de azedas', 'sal de Epsom', 'sal de Glauber', 'sal de Júpiter', 'sal de Saturno', 'sal de Seldlitz', 'sal de Vichy', 'sanguento', 'sanguícola', 'sanguinária', 'sanguinarina', 'sanguinário', 'sanguínea', 'sanguíneo', 'sanguinidade', 'sanguinolária', 'sanguinoso', 'saprozoico', 'sarcoide', 'sarcopioide', 'sarigué', 'sarigueia', 'seborreia', 'seborreico', 'secantoide', 'selenoide', 'semiesferoide', 'semiesferoide', 'semirracional', 'semirradiado', 'semirreal', 'semirreboque', 'semirrei', 'semirreligioso', 'semirrígido', 'semirromano', 'semirroto', 'semissábio', 'semissagitado', 'semissecular', 'semissedentário', 'semissegredo', 'semisselvagem', 'semisseptenário', 'semissepulto', 'semissilvestre', 'semissoberania', 'semissoberano', 'semissom', 'semissoma', 'semissonora', 'semissonoro', 'senoide', 'sentimentaloide', 'sepaloide', 'sequela', 'sequência', 'sequenciação', 'sequencial', 'sequenciar', 'sequente', 'sequestração', 'sequestrador', 'sequestrar', 'sequestrável', 'sequestre', 'sequestro', 'sequoia', 'sericoia', 'sesamoide', 'sialorreia', 'sialorreico', 'sifiloide', 'sifonoide', 'sigmoide', 'siliquiforme', 'siluroide', 'sinoico', 'sintoxoide', 'sinusoide', 'sobre-endividamento', 'sobre-elevar', 'sobre-eminência', 'sobre-eminente', 'sobre-emissão', 'sobre-endividar', 'sobre-erguer', 'sobre-errogação', 'sobre-exaltação', 'sobre-exaltar', 'sobre-excedente', 'sobre-exceder', 'sobre-excelência', 'sobre-excelente', 'sobre-excitação', 'sobre-excitado', 'sobre-excitante', 'sobre-excitar', 'sobre-exploração', 'sobre-expor', 'sobre-exposição', 'sobrevoo', 'sociolinguista', 'sociolinguística', 'sociolinguístico', 'soia', 'sol de gata', 'solenoide', 'sopa de urso', 'sopinha de massa', 'soteia', 'suaviloquente', 'subáqueo', 'subaracnoide', 'subequilateral', 'subsequência', 'subsequente', 'subunguiculado', 'sulfonaftaleico', 'sulfuroide', 'supraescapular', 'supraesternal', 'supraestrutura', 'supraexcitar', 'supraoccipital', 'supraocular', 'supraorbital', 'supraorbitário', 'suprarracial', 'suprarracional', 'suprarregional', 'suprarrenal', 'suprarrenalite', 'suprassensibilidade', 'suprassensível', 'suprassumo', 'suspensoide', 'tabloide', 'taiuva', 'talagoia', 'tangentoide', 'taoismo', 'taoista', 'taquipneia', 'taquipneico', 'tenioide', 'tênis de mesa', 'teodiceia', 'tepaloide', 'termocroico', 'terra a terra', 'terra de ninguém', 'terra de Sevilha', 'terra de Siena', 'testa de ferro', 'testa de ponte', 'teteia', 'tetequera', 'tetraploide', 'tifoide', 'tigroide', 'tiguera', 'tilacoide', 'timeleia', 'tinta da China', 'tipoia', 'tireoide', 'tireoideia', 'tiro de guerra', 'tiroide', 'tirsoide', 'toino', 'tordeia', 'torrão de Alicante', 'toucinho do céu', 'tourão-do-mato', 'toxicoide', 'toxoide', 'tracoide', 'trairamboia', 'tramoia', 'tranquilamente', 'tranquilidade', 'tranquilização', 'tranquilizador', 'tranquilizante', 'tranquilizar', 'tranquilo', 'trapezoide', 'traqueia', 'traqueia-artéria', 'traqueico', 'traqueoide', 'traquitoide', 'traumatopneico', 'tricinquentenário', 'tricoide', 'tricroico', 'trioico', 'triploide', 'trocoide', 'troia', 'troica', 'troico', 'troixa de ovos', 'tromba de boi', 'tromboide', 'trouxa de ovos', 'tuberculoide', 'tuberoide', 'tucanaboia', 'tuiuca', 'turbinosfenoide', 'turbinosfenoideo', 'uaruremboia', 'ubiquidade', 'ubiquismo', 'ubiquista', 'ubiquitário', 'ubiquitarismo', 'ulceroide', 'ulcoide', 'ultraesdrúxulo', 'ultraetimológico', 'ultraexistência', 'ultraexistente', 'ultrainfernal', 'ultraoceânico', 'ultraortodoxo', 'ultrarradical', 'ultrarrápido', 'ultrarreação', 'ultrarreacionária', 'ultrarreacionário', 'ultrarrealismo', 'ultrarrealista', 'ultrarrevolucionária', 'ultrarrevolucionário', 'ultrarrigoroso', 'ultrarromântica', 'ultrarromântico', 'ultrarromantismo', 'ultrarromantizar', 'ultrarroxo', 'ultrassecreto', 'ultrassecular', 'ultrassensível', 'ultrassofisticado', 'ultrassolar', 'ultrassom', 'ultrassônico', 'ultrassonografia', 'ultrassonográfico', 'ultrassonógrafo', 'ultrassonoro', 'ultraterreno', 'umbigo de freira', 'unguentáceo', 'unguentar', 'unguentário', 'unguento', 'ungui', 'unguiculado', 'unguífero', 'unguiforme', 'unguinoso', 'unha de fome', 'unhas de fome', 'ureia', 'ureico', 'uretrorreia', 'uretrorreico', 'uretrotromboide', 'urobenzoico', 'uroide', 'urorreia', 'urorreico', 'vacinoide', 'vaniloquência', 'vaniloquente', 'variceloide', 'varioloide', 'vedoia', 'verbo de encher', 'verborreia', 'verborreico', 'vidro de cheiro', 'vinho de caju', 'vinho de cheiro', 'vinho de maçã', 'vinho de maçãs', 'vinho de palma', 'vinte e quatro horas', 'vintém de Santo Antônio', 'viola da terra', 'viola de amor', 'viola de arame', 'volta no meio', 'voo', 'xantoproteico', 'xantorreico', 'xifoide', 'xiloide', 'xistoide', 'zé da véstia', 'zé dos anzois', 'zebroide', 'zeida', 'zoeia', 'zoico', 'zoide', 'zoo', 'zoofitoide', 'zoogleia', 'zooide'];
    $resposta = superReplace($antes, $depois, $resposta);

    $pesquisarPor =  ['incorporamonos',  'possivel', 'semigasto',  'nirse',  'semilouca',  'Perdoeme',  'vitima', 'tirse',  'meiamorte',   'semiderruída',  'conde-nado', 'circunstancia',  'Africa', 'afastase',  'contoulhe',  'sentarse',  'conserválo',   'JOANNA DE NGELIS', 'obvio', 'autocompaixão',  'sócioeconômica',   'multimilenarmente', 'arquipelagos' , 'possívelmente',  'autoanálise',  'sobrevivencia',  'irreversível',  'experiencia', 'permirtir', 'Possível',  'apóia', 'apóiam', 'suicidio',  'ü', 'CANDIDO', 'heróicos', 'conseqüências', 'Rei o de', 'q e', 'c\'oração', 'beneficio', 'motiválos', 'utilizandolhe', 'diz r', 'endereçamse', 'no meamos', 'nacâmara', 'benção', 'ridiculo', 'Entretando', 'aciona-los', 'idéia', 'idéias', 'tranqüila', 'CORRIGÊNDA', 'corrigênda', 'Corintios', 'entremostramos', 'senhorearmos', 'respeita-la', 'dágua', 'arreda-los', 'socorre-lo', 'esconde-las'];
    $substituirPor = ['incorporamo-nos', 'possível', 'semi gasto', 'tir-se', 'semi louca', 'Perdoe-me', 'vítima', 'tir-se', 'meia morte',  'semi derruída', 'condenado',  'circunstância',  'África', 'afasta-se', 'contou-lhe', 'sentar-se', 'conservá-lo',  'JOANNA DE ÂNGELIS', 'óbvio', 'auto compaixão', 'sócio econômica', 'multi milenarmente', 'arquipélagos' , 'possivelmente',  'auto análise', 'sobrevivência',  'irreversivel',  'experiência', 'permitir',  'Possivel',  'apoia', 'aoóiam', 'suicídio',  'u', 'CÂNDIDO', 'heroicos', 'consequências', 'Reino de', 'que', 'coração', 'benefício', 'motivá-los', 'utilizando-lhe', 'dizer', 'endereçam-se', 'nomeamos', 'na câmara', 'bênção', 'ridículo', 'Entretanto', 'acioná-los', 'ideia', 'ideias', 'tranquila', 'CORRIGENDA', 'corrigenda', 'Coríntios', 'entre mostramos', 'senhorear-mos', 'respeitá-la', 'd\'água', 'arredá-los', 'socorrê-lo', 'escondê-las'];
    $resposta = superReplace($pesquisarPor, $substituirPor, $resposta);

    $pesquisarPor = [PHP_EOL . '- ', '.', ' -t', '...',  ':',  '( ', ' )', ' ,', ':',  '--'];
    $substituirPor = [PHP_EOL . '—', '. ', '-t', '... ', ': ', ' (', ') ', ', ', ': ', '-'];
    $resposta = str_replace($pesquisarPor, $substituirPor, $resposta);


    $pesquisarPor =  ['. ' . PHP_EOL, ' -t', '... ' . PHP_EOL, '  ', '. <', '::'];
    $substituirPor = ['.' . PHP_EOL,  '-t',  '...' . PHP_EOL,  ' ',  '.<',  ':'];
    $resposta = str_replace($pesquisarPor, $substituirPor, $resposta);





    $resposta =  preg_replace("/(.[\wÀ-ú ,])\n([a-zA-Zà])/", "$1 $2", $resposta);

    // Retirar qubra de linha que vem com abertura de aspas de letra minúscula
    $resposta =  preg_replace("/\n“([a-z])/", " “$1", $resposta);
    $resposta =  preg_replace("/\n“([a-z])/", " “$1", $resposta);

    // Retirar qubra de linha que vem com abertura de parenteses de letra minúscula
    $resposta =  preg_replace("/\n\(([a-z])/", " ($1", $resposta);

    // Quebra de linha com numero
    $resposta =  preg_replace("/\n([0-9]{1,3})/", " $1", $resposta);



    // Retirar qubra de linha que vem com abertura de aspas de letra minúscula
    $resposta =  preg_replace("/\n“([a-zA-Z])/", " “$1", $resposta);
    $resposta =  preg_replace("/\n“([a-zA-Z])/", " “$1", $resposta);
    $resposta =  preg_replace("/[a-z]\n–/", " “$1 –", $resposta);

    // Retirar qubra de linha que vem com abertura de parenteses de letra minúscula
    $resposta =  preg_replace("/\)\n([a-zA-Z])/", ") $1", $resposta);
    $resposta =  preg_replace("/\n\(([a-zA-Z])/", " ($1", $resposta);
    $resposta =  preg_replace("/\n“(.[\wÀ-ú ]*)/", " “$1", $resposta);

    $resposta =  preg_replace("/([a-z])\n— /", " $1 — ", $resposta);

    $resposta =  preg_replace("/\n\[([0-9])/", " [$1", $resposta);


    // Quebra de linha com numero
    $resposta =  preg_replace("/\n([0-9]{1,3})/", " $1", $resposta);




    // corrigir erros:


    $antes  = ['Jesus-Cristo', 'tõda', 'calcêta', 'íntimamente', '­', ' ê ',  'irmáos'    , 'çàes' , 'çáo',  'çdes'];
    $depois = ['Jesus Cristo', 'toda', 'calceta', 'intimamente', '-', ' é ',  'irmãos'    , 'ções',  'ção',  'ções'];
    $resposta = superReplace($antes, $depois, $resposta);



    // livros scaneados
    $antes  = ['  ', 'par a ', 'J esus', ';', 'entr es', '­ lhe',  'cr er', 'por ém',  'corpór eo'];
    $depois = [' ',  'para ',  'Jesus',  ';', 'entres',  '­lhe',   'crer',  'porém',   'corpóreo'];
    $resposta = superReplace($antes, $depois, $resposta);

    $resposta = preg_replace("/([0-9]{1,4}): ([0-9]{1,4})/", "$1:$2", $resposta);



    return $resposta;
}












function secoundAction($content){

    $resposta = $content;

    // Nota de rodapé
    // [1] e [1*]
    //
    $resposta =  preg_replace("/\[([0-9]{1,3})\*\](.[\wÀ-ú.!?º–—\-, '“’“”:;\/\(\)]*)/", "<p> <a href=\"#ftnt_ref$1\" id=\"ftnt$1\">[ $1 ]</a> <span> $2</span></p>", $resposta);

    $resposta =  preg_replace("/\# \- \. \. \. /", "...", $resposta);



    // livros scaneados
    $antes  = ['   ',];
    $depois = [' ', ];




    // Quebra de linha errada
    $resposta = str_replace(' -
    ', ' - ', $resposta);

    $resposta = preg_replace("/[a-z]\n\"/", '$1 "', $resposta);

    // Colocar ***
    $resposta =  preg_replace("/\n\* \* \*/\n", "\n\n<br><br><div class=\"text-center\">* * *</div><br>\n\n", $resposta);
    $resposta =  preg_replace("/\n\* \*\*\n/", "\n\n<br><br><div class=\"text-center\">* * *</div><br>\n\n", $resposta);
    $resposta =  preg_replace("/\n\*\* \*/\n", "\n\n<br><br><div class=\"text-center\">* * *</div><br>\n\n", $resposta);
    $resposta =  preg_replace("/\n\*\*/\n", "\n\n<br><br><div class=\"text-center\">* * *</div><br>\n\n", $resposta);
    $resposta =  preg_replace("/- O -/", "\n\n<br><br><div class=\"text-center\">* * *</div><br>\n\n", $resposta);
    $resposta =  preg_replace("/– 0 –/", "\n\n<br><br><div class=\"text-center\">* * *</div><br>\n\n", $resposta);
    $resposta =  preg_replace("/-  0  -/", "\n\n<br><br><div class=\"text-center\">* * *</div><br>\n\n", $resposta);
    $resposta =  preg_replace("/— 0 -/", "\n\n<br><br><div class=\"text-center\">* * *</div><br>\n\n", $resposta);
    //$resposta =  preg_replace("\°\°\°", "\n\n<br><br><div class=\"text-center\">* * *</div><br>\n\n", $resposta);

    // Colocar ***
    $resposta =  preg_replace("/\*\*\*/", "\n\n<br><br><div class=\"text-center\">* * *</div><br>\n\n", $resposta);
    $resposta =  preg_replace("/\n\*\n/", "\n\n<br><br><div class=\"text-center\">* * *</div><br>\n\n", $resposta);



    // Colocar class c1 em #c1
    $resposta =  preg_replace("/\n#c1 (.[\wÀ-ú.!:?º––\-,; “\"'”\/\(\)ºª—=\"\<\>]*)\n/", "\n <div><i>$1</i></div>\n", $resposta);

    // Colocar H4 em ##
    $resposta =  preg_replace("/\n#### (.[\wÀ-ú.!:?º––\-,; “\"'”\/\(\)ºª—=\"]*)\n/", "\n<h4 if='$1'>$1</h4>\n", $resposta);

    // Colocar H3 em ##
    $resposta =  preg_replace("/\n### (.[\wÀ-ú.!:?º––\-,; “\"'”\/\(\)ºª—=\"]*)\n/", "\n<h3 if='$1'>$1</h3>\n", $resposta);


    // Colocar H2 em ##
    $resposta =  preg_replace("/\n## (.[\wÀ-ú.!:?º––\-,; “\"'”\/\(\)ºª—=\"]*)\n/", "\n<h2 if='$1'>$1</h2>\n", $resposta);

    // Colocar H1 em #
    $resposta =  preg_replace("/\n# (.[\wÀ-ú.!:?º––\-,; “\"'”\/\(\)ºª—]*)\n/", "\n\n<h1>$1</h1>\n", $resposta);

    // Colocar citacao
    $resposta =  preg_replace("/#cite (.[\wÀ-ú.!:?º––\-,; “\"'”\/\(\)ºª—]*)\n/", "\n\n<p class='citacao'>$1</p>\n", $resposta);
    $resposta =  preg_replace("/#fonte (.[\wÀ-ú.!:?º––\-,; “\"'”\/\(\)ºª—]*)\n/", "\n\n<p class='fonte'>$1</p>\n", $resposta);


    // Parágrafo em tudo
    $resposta =  preg_replace("/(.[\wÀ-ú.\‘!:;?º––\-, \"“”’\(\)\/=+%\[\]]*)(\.|\?|!|:|;|. ”|!”|.\)‘)\n/", "<p>$1$2</p>\n", $resposta);



    // Nota de rodapé
    // [1] e [1*]
    //
    $resposta =  preg_replace("/\[([0-9]{1,3})\]/", " <a href=\"#ftnt$1\" id=\"ftnt_ref$1\">[$1]</a> ", $resposta);





    // Autor
    $resposta =  preg_replace("/#autor (.[\wÀ-ú.!:?º––\-, “”]*)\n/", "
    
    <div style=\"text-align: center; margin-top: 100px;\">
        <div style=\" font-family: sans-serif; font-size: 200%; margin-bottom: 100px;\">
    
            Por:<br>
            $1
        </div>
    </div>
    
    ", $resposta);


    // Médium
    $resposta =  preg_replace("/#medium (.[\wÀ-ú.!:?º––\-, “”]*)\n/", "
    
    <div style=\"text-align: center; margin-top: 100px;\">
        <div style=\" font-family: sans-serif; font-size: 200%; margin-bottom: 100px;\">
    
            Psicografado Por:<br>
            $1
        </div>
    </div>
    
    ", $resposta);



    // Titulo
    $resposta =  preg_replace("/#titulo (.[\wÀ-ú.!:?º\-!––\-, “”]*)\n/", "
    
        <div style=\"font-size: 400%; text-align: center; \">
            $1
        </div>
    
    ", $resposta);



    // Espirito
    $resposta =  preg_replace("/\n#espirito (.[\wÀ-ú.!:?º––\-, “”]*)\n/", "
    
            <div style=\"margin-top: 150px;font-size: 200%; text-align: center\">
                Ditado por:<br>
                $1
            </div>
    
    ", $resposta);


    // serie
    $resposta =  preg_replace("/\n#serie (.[\wÀ-ú.!:?º––\-, “”]*)\n/", "
    
        <div style=\" font-family: sans-serif; font-size: 200%; margin-bottom: 100px; text-align: center\">
            $1
         </div>
    
    ", $resposta);




    $l1 = '<h1>';
    $l2 = '
    
    <div style="page-break-after: always;"></div>
    
    
    <h1>';

    $resposta = str_replace($l1, $l2, $resposta);





    // Correções
    $resposta =  preg_replace('#<br><br><div class="text-center">\* \* \*</div><br>\n\n\n<br><br><div class="text-center">\* \* \*</div><br>#', "<br><br><div class=\"text-center\">* * *</div><br>", $resposta);

    $resposta =  preg_replace('/\n<img(.[\wÀ-ú.!?ºª§–—, \'“’="“”:\-\.\/;\(\)]*): /','
<img$1:',$resposta);
    $resposta =  preg_replace('/\n<img(.[\wÀ-ú.!?ºª§–—, \'“’="“”:\-\.\/;\(\)]*)\. /','
<img$1.',$resposta);
    $resposta =  preg_replace('/\n<img(.[\wÀ-ú.!?ºª§–—, \'“’="“”:\-\.\/;\(\)]*)\. /','
<img$1.',$resposta);
    $resposta =  preg_replace('/\n<img(.[\wÀ-ú.!?ºª§–—, \'“’="“”:\-\.\/;\(\)]*)\. /','
<img$1.',$resposta);

    $resposta = str_replace('<br><br><div class="text-center">* * *</div><br>
    
    
    
    <br><br><div class="text-center">* * *</div><br>', '<br><br><div class="text-center">* * *</div><br>', $resposta);


    $resposta = str_replace('<br><br><div class="text-center">* * *</div><br>


    <br><br><div class="text-center">* * *</div><br>', '<br><br><div class="text-center">* * *</div><br>', $resposta);




    $resposta = str_replace('<p>".</p>', '".', $resposta);
    $resposta = str_replace('<br><br><div class="text-center">* * *</div><br>
    
    
    <br><br><div class="text-center">* * *</div><br>', '<br><br><div class="text-center">* * *</div><br>', $resposta);

    $resposta = str_replace('<p>":</p>', '":', $resposta);
    $resposta =  preg_replace("/<p>\", (.[\wÀ-ú.!?º–—\-, '“’“”:;]*)<\/p>/", "\", $1", $resposta);
    $resposta =  preg_replace("/<p>\"\. (.[\wÀ-ú.!?º–—\-, '“’“”:;]*)<\/p>/", "\". $1", $resposta);

    $resposta =  preg_replace("/\n\//", "/", $resposta);





    $copy = file_get_contents('copyr.html');


    $fim = '
    
    <div style="page-break-after: always;"></div>
    
            
    <div style=" font-family: sans-serif; font-size: 200%; margin-bottom: 100px; text-align: center">
    <hr>
        FIM
    <hr>
        
     </div>';



    $resposta = '
    
    
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://www.nepe.wab.com.br/admin/css/style.css" >
    
    
    <style>
        .citacao {
            font-size: 170%;
            color: #6b6b6b;
            text-align: right;
            margin-bottom: 0px;
        }
    </style>
    <style>
        .fonte {
            font-size: 110%;
            color: #303030;
            text-align: right;
            margin-top: 0px;
        }
        h1 {
            text-align: center;
        }
        .text-center{
            text-align: center;
        }    
    </style>
    
    
    
    
    
    
    <div style="page-break-after: always;"></div>
    
    
    
    
    
    '.$copy.$resposta.$fim;


// Tratamentos finais
// juntar mateus 12: 10  pra fincar mateus 12:10
$resposta =  preg_replace("/([0-9]{1,4})\: ([0-9]{1,4})/", "$1:$2", $resposta);

// Corrigir retisçencias
$resposta = str_replace('. . ,', '...', $resposta);
$resposta = str_replace('. . .', '...', $resposta);
$resposta = str_replace('... .', '...', $resposta);
$resposta = str_replace('...,', '...', $resposta);


$resposta =  preg_replace("/([a-z])\. \.\./", "$1...", $resposta);
$resposta =  preg_replace("/([a-z]) \.\.\./", "$1...", $resposta);
$resposta =  preg_replace("/([a-z])\.\.\. \. /", "$1... ", $resposta);
$resposta =  preg_replace("/([a-z])\. \. /", "$1...", $resposta);
$resposta =  preg_replace("/([a-z])\.\.\. \./", "$1...", $resposta);


// inicio de fala
$resposta = str_replace('<p>-', '<p>— ', $resposta);
$resposta = str_replace('<p>—  ', '<p>— ', $resposta);

// Pontuação
$resposta =  preg_replace("/([a-z]) !/", "$1!", $resposta);
$resposta =  preg_replace("/([a-z]) \. /", "$1. ", $resposta);
$resposta =  preg_replace("/([a-z])\,([a-z])/", "$1, $2", $resposta);
$resposta =  preg_replace("/([a-z])\,\. ([a-z])/", "$1, $2", $resposta);

// Corrigir quebra de linha em aspras
$resposta = str_replace("d<p>'", "d'", $resposta);
$resposta = str_replace("n<p>'", "n'", $resposta);
$resposta = str_replace("n
<p>'", "<p>n'", $resposta);

// erros ortográficos que persistem

$resposta = str_replace(" nalma ", " n'alma ", $resposta);
$resposta = str_replace("crêem", "creem", $resposta);
$resposta = str_replace("juizes", "juízes", $resposta);
$resposta = str_replace(" côr ", " cor ", $resposta);
$resposta = str_replace("duvidálo", "duvidá-lo", $resposta);
$resposta = str_replace("vítimara", "vitimara", $resposta);

$resposta = str_replace('interrogáLo', 'interrogá-Lo', $resposta);
$resposta = str_replace('possivel', 'possível', $resposta);
$resposta = str_replace('chamandoo', 'chamando-o', $resposta);
$resposta = str_replace('afastálo', 'afastá-lo', $resposta);
$resposta = str_replace('tornandose', 'tornando-se', $resposta);
$resposta = str_replace('deixandovos', 'deixando-vos', $resposta);
$resposta = str_replace('conduzindoos', 'conduzindo-os', $resposta);
$resposta = str_replace('dizerespeito', 'diz respeito', $resposta);
$resposta = str_replace('impossivel', 'impossível', $resposta);
$resposta = str_replace('tornandose', 'tornando-se', $resposta);
$resposta = str_replace('vítimado', 'vitimado', $resposta);
$resposta = str_replace('oferecendoTe', 'oferecendo-Te', $resposta);
$resposta = str_replace('tinhase', 'tinha-se', $resposta);
$resposta = str_replace('izarlhe', 'izar-lhe', $resposta);
$resposta = str_replace(' a. C.', ' a.C.', $resposta);
$resposta = str_replace('aramLhe', 'aram-Lhe', $resposta);
$resposta = str_replace('avamno', 'avam-no', $resposta);


// hífem
$resposta =  preg_replace("/([a-z])-\n([a-z])/", "$1$2", $resposta);
$resposta =  preg_replace("/\<\/p\>\n(.*?)-\n\<\p\>([a-z])/", "<p>$1$2", $resposta);
$resposta =  preg_replace("/([a-záéíóúàèìòùâêîôûãõ])- ([a-záéíóúàèìòùâêîôûãõ])/", "$1$2", $resposta);

//Separadores
$resposta = str_replace(" ★ ", "<br><br><div class=\"text-center\">* * *</div><br>", $resposta);
$resposta = str_replace("<p>★", "<br><br><div class=\"text-center\">* * *</div><br><p>", $resposta);


 // Parênteses
$resposta =  preg_replace("/\(\n\<p\>\*\)(.*?)\<\/p\>\n /", "(*)$1</p>", $resposta);
$resposta =  preg_replace("/\<\/p\>\n\(\n\<p\>\*\)/", "(*)", $resposta);
$resposta =  preg_replace("/ \(\n\<p\>\*\)/", "(*)", $resposta);
$resposta =  preg_replace("/\<\/p\>\n\(\*\n\<p\>\*\)/", "(*)</p><p>", $resposta);


// $resposta = corrigirReferencias($resposta);



//    <h1>... </h1>
$resposta =  preg_replace("/\<h[0-9]\>\.\.\. \<\/h[0-9]\>/", "...", $resposta);
$resposta =  preg_replace("/\(\<p\>\*\)(.*?)\<\/p\>/", "<p>*$1</p>", $resposta);


$resposta = str_replace('
<br><br><div class="text-center">* * *</div><br>



<br><br><div class="text-center">* * *</div><br>', '<br><br><div class="text-center">* * *</div><br>',$resposta);

$resposta =  preg_replace("/\<h1\>S\. O\. S\. \<\/h1\>\n\n\<p\>/", "<p>S.O.S ", $resposta);

$resposta =  preg_replace("/\<h1\>P\. S\. \<\/h1\>\n\n\<p\>/", "<p>P.S. ", $resposta);











    return $resposta;


}



















function corrigirReferencias($texto){
    $book[1] = "GÊNESIS|GN|ÊXODO|EX|LEVÍTICO|LV|NÚMEROS|NM|DEUTERONÔMIO|DT|JOSUÉ|JS|JUÍZES|JZ|RUTE|RT|1 SAMUEL|I SAMUEL|1SM|2 SAMUAL|II SAMUEL|2SM|1 REIA|I REIS|1RS|II REIS|2 REIS|2RS|13|1CR|1 CRÔNICAS|2 CRÔNICAS|I CRÔNICAS|II CRÔNICAS|2CR|ESDRAS|ED|NEEMIAS|NE|ESTER|ET|JÓ|JÓ|SALMOS|SL|PROVÉRBIOS|PV|ECLESIASTES|EC|CÂNTICO DOS CÂNTICOS|CT|ISAÍAS|IS|JEREMIAS|JR|LAMENTAÇÕES DE JEREMIAS|LM|EZEQUIEL|EZ|DANIEL|DN|OSÉIAS|OS|JOEL|JL|AMÓS|AM|OBADIAS|OB|JONAS|JN|MIQUÉIAS|MQ|NAUM|NA|HABACUQUE|HC|SOFONIAS|SF|AGEU|AG|ZACARIAS|ZC|MALAQUIAS|ML|MATEUS|MT|MARCOS|MC|LUCAS|LC|JOÃO|JO|ATOS|AT|ROMANOS|RM|1 CORÍNTIOS|I CORÍNTIOS|1CO|2 CORÍNTIOS|II CORÍNTIOS|2CO|GÁLATAS|GL|EFÉSIOS|EF|FILIPENSES|FP|COLOSSENSES|CL|I TESSALONICENSES|1TS|1 TESSALONICENSES|2 TESSALONICENSES|II TESSALONICENSES|2TS|1 TIMÓTEO|2 TIMÓTEO|I TIMÓTEO|1TM|II TIMÓTEO|2TM|TITO|TT|FILEMOM|FM|HEBREUS|HB|TIAGO|TG|I PEDRO|1PE|1 PEDRO|2 PEDRO|II PEDRO|2PE|1 JOÃO|2 JOÃO|3 JOÃO|I JOÃO|1JO|II JOÃO|2JO|III JOAO|3JO|JUDAS|JD|APOCALIPSE|AP";
        $book[2] = "gênesis|gn|êxodo|ex|êx|levítico|lv|números|nm|deuteronômio|dt|josué|js|juízes|jz|rute|rt|1 samuel|I samuel|1sm|2 samual|II samuel|2sm|1 reia|I reis|1rs|II reis|2 reis|2rs|13|1cr|1 crônicas|2 crônicas|I crônicas|II crônicas|2cr|esdras|ed|neemias|ne|ester|et|jó|jó|salmos|sl|provérbios|pv|eclesiastes|ec|cântico dos cânticos|ct|isaías|is|jeremias|jr|lamentações de jeremias|lm|ezequiel|ez|daniel|dn|oséias|os|joel|jl|amós|am|obadias|ob|jonas|jn|miquéias|mq|naum|na|habacuque|hc|sofonias|sf|ageu|ag|zacarias|zc|malaquias|ml|mateus|mt|marcos|mc|lucas|lc|joão|jo|atos|at|romanos|rm|1 coríntios|I coríntios|1co|2 coríntios|II coríntios|2co|gálatas|gl|efésios|ef|filipenses|fp|colossenses|cl|I tessalonicenses|1ts|1 tessalonicenses|2 tessalonicenses|II tessalonicenses|2ts|1 timóteo|2 timóteo|I timóteo|1tm|II timóteo|2tm|tito|tt|filemom|fm|hebreus|hb|tiago|tg|I pedro|1pe|1 pedro|2 pedro|II pedro|2pe|1 joão|2 joão|3 joão|I joão|1jo|II joão|2jo|III joao|3jo|judas|jd|apocalipse|ap";
        $book[3] = "Gênesis|Gn|Êxodo|Ex|Êx|Levítico|Lv|Números|Nm|Deuteronômio|Dt|Josué|Js|Juízes|Jz|Rute|Rt|1 Samuel|I Samuel|1Sm|2 Samual|II Samuel|2Sm|1 Reia|I Reis|1Rs|II Reis|2 Reis|2Rs|13|1Cr|1 Crônicas|2 Crônicas|I Crônicas|II Crônicas|2Cr|Esdras|Ed|Neemias|Ne|Ester|Et|Jó|Jó|Salmos|Sl|Provérbios|Pv|Eclesiastes|Ec|Cântico dos Cânticos|Ct|Isaías|Is|Jeremias|Jr|Lamentações de Jeremias|Lm|Ezequiel|Ez|Daniel|Dn|Oséias|os|Joel|Jl|Amós|Am|Obadias|Ob|Jonas|Jn|Miquéias|Mq|Naum|na|Habacuque|Hc|Sofonias|Sf|Ageu|Ag|Zacarias|Zc|Malaquias|Ml|Mateus|Mt|Marcos|Mc|Lucas|Lc|João|Jo|Atos|At|Romanos|Rm|1 Coríntios|I Coríntios|1Co|2 Coríntios|II Coríntios|2Co|Gálatas|Gl|Efésios|Ef|Filipenses|Fp|Colossenses|Cl|I Tessalonicenses|1Ts|1 Tessalonicenses|2 Tessalonicenses|II Tessalonicenses|2Ts|1 Timóteo|2 Timóteo|I Timóteo|1Tm|II Timóteo|2tm|Tito|Tt|Filemom|Fm|Hebreus|Hb|Tiago|Tg|I Pedro|1Pe|1 Pedro|2 Pedro|II Pedro|2Pe|1 João|2 João|3 João|I João|1Jo|II João|2jo|III Joao|3Jo|Judas|Jd|Apocalipse|Ap";


    // Corrigir referências com problema

    //Mateus: 13-3.
    $preg = "/(".$book[3].")(.*?)([0-9]{1,4})-([0-9]{1,4})/";
    $texto =  preg_replace($preg, "$1 $3:$4", $texto);


    // os o Evangelho e examinemos os escritos de João, no Capítulo 14, versículo 2
    $preg = "/(".$book[3].")(.*?)Capítulo(.*?)([0-9]{1,3})(.*?)versículo(.*?)([0-9]{1,3})/";
    $texto =  preg_replace($preg, "$1$2Capítulo$3$4$5versículo$6$7 ($1 $4:$7)", $texto);

    for ($i=1; $i < 4; $i++) {


        //João - 9: 1 a 41.
        $preg = "/(".$book[$i].") \- ([0-9]{1,4})\: ([0-9]{1,4}) a ([0-9]{1,4})/";
        $texto =  preg_replace($preg, "$1 $2:$3-$4", $texto);

       // João - 14:16 e seguintes
        $preg = "/(".$book[$i].") \- ([0-9]{1,4})\:([0-9]{1,4})/";
        $texto =  preg_replace($preg, "$1 $2:$3", $texto);


        //João - 9:  1 a 41.
        $preg = "/(".$book[$i].") \- ([0-9]{1,4})\:  ([0-9]{1,4}) a ([0-9]{1,4})/";
        $texto =  preg_replace($preg, "$1 $2:$3-$4", $texto);


        //João — 8 :  3 a 11
        $preg = "/(".$book[$i].") — ([0-9]{1,4}) :  ([0-9]{1,4}) a ([0-9]{1,4})/";
        $texto =  preg_replace($preg, "$1 $2:$3-$4", $texto);

        // Mateus — 17 :  9

    }




return $texto;

}


function ajustarIndice($content)
{

    $start = '#indice_inicio';
    $end = '#indice_fim';

    $pos1 = strpos($content,$start);

    var_dump($pos1);

    $pos2 = strpos($content,$end);

    var_dump($pos2);

    $resposta = substr($content, $pos1 + strlen($start), $pos2-$pos1-strlen($end)-3);

    $corpo = substr($content,0,$pos1).substr($content,$pos2+strlen($end), strlen($content));


    $resposta = preg_replace("/( | )(\.){0,350}(	|	)[0-9]{1,3}\n/", "\n",$resposta );

    $resposta = preg_replace('/\n\n/', "\n",$resposta );
    $resposta = preg_replace('/\.\. [0-9]{1,3}\n/', "\n",$resposta );
    $resposta = preg_replace('/\./', "",$resposta );
    $resposta = preg_replace('/\n /', "\n",$resposta );
    $resposta = preg_replace('/ \n/', "\n",$resposta );
    $resposta = preg_replace("/ pág [0-9]{1,3}/", "",$resposta );
    $resposta = preg_replace("/([0-9]{1,3}) /", "$1 - ",$resposta );


    $resposta = trim($resposta);
    $resposta = preg_replace('/\n/', "|",$resposta );


    if (substr($resposta, strlen($resposta)-2,1) == '|'){
        $resposta = substr($resposta,0,strlen($resposta)-2);
    }

    var_dump($resposta);


    $corpo = preg_replace("/\n[0-9]{1,3}\n([0-9]{1,3})\n($resposta)\n/", "\n\n\n\n# $1 - $2\n\n\n",$corpo );
    $corpo = preg_replace("/\n($resposta)\n/", "\n\n\n\n# $1\n\n\n",$corpo );

    echo '-----------------------';

    // Tentativa 2
    $resposta = str_replace(' - ','\n',$resposta);
    $corpo = preg_replace("/\n($resposta)\n/", "\n\n\n\n# $1\n\n\n",$corpo );


    // Tentativa 3
    $resposta = str_replace(': ',':\n',$resposta);
    $corpo = preg_replace("/\n($resposta)\n/", "\n\n\n\n# $1\n\n\n",$corpo );
    //var_dump($corpo);

    // Tentativa 4
    $corpo = preg_replace("/\n([0-9]{1,3})(\.|)(.*?)\n/", "\n\n\n\n# $3\n\n\n",$corpo );
    //var_dump($corpo);


    return $corpo;
}



     function bibleReference($textToVerify, $isLink = 1)
    {
        ini_set('memory_limit',-1);
        $value = $textToVerify;
        // Referências Bíblicas

        $livros = getBibleBooksExpresion();

        // Corrgir notação numérica errada
        // Provérbios 2.1-5
        $value = preg_replace("/(.*?) ([0-9]{1,3})\.([0-9]{1,3})\-([0-9]{1,3})/", "$1 $2:$3-$4", $value);

        // Corrgir nomes de livros errados

        $value = str_replace('PRIMEIRA ESPÍSTOLA AOS CORÍNTIOS', 'I Coríntios',$value);
        $value = str_replace('SEGUNDA ESPÍSTOLA AOS CORÍNTIOS', 'II Coríntios',$value);
        $value = str_replace('ATOS DOS APÓSTOLOS', 'Atos',$value);
        $value = str_replace('Atos dos Apóstolos', 'At',$value);
        $value = str_replace('2Cor ', '2Co ',$value);
        $value = str_replace('(Mat.<br>', 'Mt ',$value);
        $value = str_replace('1ª Epístola aos Coríntios, Cap. XV, versículo ', '1Co 15',$value);
        $value = str_replace('1ª Epístola aos Coríntios, Cap.  ', '1Co ',$value);
        $value = str_replace('2ª Epístola aos Coríntios, Cap.  ', '2Co ',$value);
        $value = str_replace('primeira epístola aos coríntios, capítulo', '1Co ',$value);
        $value = str_replace('segunda epístola aos coríntios, capítulo', '2Co ',$value);


        $value = preg_replace("/ capítulo ([0-9]{1,3}), versículos /", " $1 ", $value);
        $value = preg_replace("/capítulo ([0-9]{1,3})o, versículo ([0-9]{1,3})/", "$1:$2 ", $value);
        $value = preg_replace("/(" . $livros . "), capítulo ([0-9]{1,3})o, versículos ([0-9]{1,3}) e ([0-9]{1,3})./", "$1 $2:$3-$4 ", $value);
        $value = preg_replace("/(" . $livros . ") ([0-9]{1,3}): ([0-9]{1,3}) e ([0-9]{1,3})/", "$1 $2:$3", $value);


        $value = preg_replace("/(" . $livros . ") ([0-9]{1,3}):([0-9]{1,3}) a ([0-9]{1,3})/", "$1 $2:$3-$4", $value);
        $value = preg_replace("/(" . $livros . ")( |, )III/", "$1 3", $value);
        $value = preg_replace("/(" . $livros . ")( |, )II/", "$1 2", $value);
        $value = preg_replace("/(" . $livros . ")( |, )IV/", "$1 4", $value);
        $value = preg_replace("/(" . $livros . ")( |, )IX/", "$1 9", $value);
        $value = preg_replace("/(" . $livros . ")( |, )I/", "$1 1", $value);
        $value = preg_replace("/(" . $livros . ")( |, )VIII/", "$1 8", $value);
        $value = preg_replace("/(" . $livros . ")( |, )VII/", "$1 7", $value);
        $value = preg_replace("/(" . $livros . ")( |, )VI/", "$1 6", $value);
        $value = preg_replace("/(" . $livros . ")( |, )V/", "$1 5", $value);

        $value = preg_replace("/(" . $livros . ")( |, )XXX/", "$1 30", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XXIII/", "$1 23", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XXII/", "$1 22", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XXIV/", "$1 24", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XXIX/", "$1 29", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XXI/", "$1 21", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XXVIII/", "$1 28", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XXVII/", "$1 27", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XXVI/", "$1 26", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XXV/", "$1 25", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XX/", "$1 20", $value);

        $value = preg_replace("/(" . $livros . ")( |, )XIII/", "$1 13", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XII/", "$1 12", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XI/", "$1 11", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XVIII/", "$1 18", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XVII/", "$1 17", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XVI/", "$1 16", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XV/", "$1 15", $value);
        $value = preg_replace("/(" . $livros . ")( |, )X/", "$1 10", $value);


        $value = preg_replace("/(" . $livros . ")( |, )XLIX/", "$1 49", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XLVIII/", "$1 48", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XLVII/", "$1 47", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XLVI/", "$1 46", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XLV/", "$1 45", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XLIV/", "$1 44", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XLIII/", "$1 43", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XLII/", "$1 42", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XLI/", "$1 41", $value);
        $value = preg_replace("/(" . $livros . ")( |, )XL/", "$1 40", $value);


        // Corrigir 2
        $value = preg_replace("/([1]) (Reis|REIS|reis|Samuel|samuel|SAMUEL|Crônicas|CRÔNICAS|crônicas|Coríntios|CORÍNTIOS|coríntios|Tessalonicenses|tessalonicenses|TESSALONICENSES|Timóteo|timóteo|TIMÓTIO|PEDRO|pedro|Pedro|JOÃO|joão|João)/", "I $2", $value);
        $value = preg_replace("/([2]) (Reis|REIS|reis|Samuel|samuel|SAMUEL|Crônicas|CRÔNICAS|crônicas|Coríntios|CORÍNTIOS|coríntios|Tessalonicenses|tessalonicenses|TESSALONICENSES|Timóteo|timóteo|TIMÓTIO|PEDRO|pedro|Pedro|JOÃO|joão|João)/", "II $2", $value);
        $value = preg_replace("/([3]) (João)/", "III $2", $value);

        //(João 18, 33:36-37)
        $stringNumbers = getNumbernsExpression();
        $stringSaparator = getSeparatorExpression();

        // 8, 31-32

        if ($isLink == 1){
            //$value = preg_replace("/(" . $livros . ")".$stringSaparator.$stringNumbers.$stringSaparator.$stringNumbers.$stringSaparator.$stringNumbers.$stringSaparator.$stringNumbers."/", "<a href='/biblia/$1/$3/$5/$9'>$1 <j>$3:$5-$9</a>", $value);
            $value = preg_replace("/(" . $livros . ")".$stringSaparator.$stringNumbers.$stringSaparator.$stringNumbers.$stringSaparator.$stringNumbers."/", "<a href='/biblia/$1/$3/$5/$7'>$1 <m>$3:<m>$5-$7</a>", $value);
            $value = preg_replace("/(" . $livros . ")".$stringSaparator.$stringNumbers.$stringSaparator.$stringNumbers."/", "<a href='/biblia/$1/$3/$5'>$1 <m>$3:<m>$5</a>", $value);

        } else {
            //$value = preg_replace("/(" . $livros . ")".$stringSaparator.$stringNumbers.$stringSaparator.$stringNumbers.$stringSaparator.$stringNumbers.$stringSaparator.$stringNumbers."/", "$1 $3:$5-$9", $value);
            $value = preg_replace("/(" . $livros . ")".$stringSaparator.$stringNumbers.$stringSaparator.$stringNumbers.$stringSaparator.$stringNumbers."/", "$1 $3:$5-$7", $value);
            $value = preg_replace("/(" . $livros . ")".$stringSaparator.$stringNumbers.$stringSaparator.$stringNumbers."/", "$1 $3:$5", $value);

        }


        /*
        $value = preg_replace("/(" . $livros . ")( )([0-9]{1,4})(\:  |\, |\,|\; |\.|\.\<br\> |\.\<br\>| |)([0-9]{1,4})(\, |\: |\:| \- | \: |\:|\.)([0-9]{1,4})( a |-| – )([0-9]{1,4})/", "<a href='/biblia/$1/$3/$5/$9'>$1 <j>$3:$5-$9</a>", $value);
        $value = preg_replace("/(" . $livros . ")(\:  |\, |\,|\; |\.|\.\<br\> |\.\<br\>| |)([0-9]{1,4})(\, |\: |\:| \- | \: |\:|\.| )([0-9]{1,4})( a |-| – |\,)([0-9]{1,4})/", "<a href='/biblia/$1/$3/$5/$7'>$1 <j>$3:$5-$7</a>", $value);
        $value = preg_replace("/(" . $livros . ")( |\:  |\, |\,|\; |\.|\.\<br\> |\.\<br\>| |)([0-9]{1,4})(\: |\:| \- | \: | - |\: |-|\.)([0-9]{1,4})/", "<a href='/biblia/$1/$3/$5'>$1 $3:$5</a>", $value);
        */

        return $value;

    }



         function getBibleBooksExpresion(){
        $lMai = "GÊNESIS|GN|ÊXODO|EX|LEVÍTICO|LV|NÚMEROS|NM|DEUTERONÔMIO|DT|JOSUÉ|JS|JUÍZES|JZ|RUTE|RT|1 SAMUEL|I SAMUEL|1SM|2 SAMUAL|II SAMUEL|2SM|1 REIA|I REIS|1RS|II REIS|2 REIS|2RS|13|1CR|1 CRÔNICAS|2 CRÔNICAS|I CRÔNICAS|II CRÔNICAS|2CR|ESDRAS|ED|NEEMIAS|NE|ESTER|ET|JÓ|JÓ|SALMOS|SL|PROVÉRBIOS|PV|ECLESIASTES|EC|CÂNTICO DOS CÂNTICOS|CT|ISAÍAS|IS|JEREMIAS|JR|LAMENTAÇÕES DE JEREMIAS|LM|EZEQUIEL|EZ|DANIEL|DN|OSÉIAS|OS|JOEL|JL|AMÓS|AM|OBADIAS|OB|JONAS|JN|MIQUÉIAS|MQ|NAUM|NA|HABACUQUE|HC|SOFONIAS|SF|AGEU|AG|ZACARIAS|ZC|MALAQUIAS|ML|MATEUS|MT|MARCOS|MC|LUCAS|LC|JOÃO|JO|ATOS|AT|ROMANOS|RM|1 CORÍNTIOS|I CORÍNTIOS|1CO|2 CORÍNTIOS|II CORÍNTIOS|2CO|GÁLATAS|GL|EFÉSIOS|EF|FILIPENSES|FP|COLOSSENSES|CL|I TESSALONICENSES|1TS|1 TESSALONICENSES|2 TESSALONICENSES|II TESSALONICENSES|2TS|1 TIMÓTEO|2 TIMÓTEO|I TIMÓTEO|1TM|II TIMÓTEO|2TM|TITO|TT|FILEMOM|FM|HEBREUS|HB|TIAGO|TG|I PEDRO|1PE|1 PEDRO|2 PEDRO|II PEDRO|2PE|1 JOÃO|2 JOÃO|3 JOÃO|I JOÃO|1JO|II JOÃO|2JO|III JOAO|3JO|JUDAS|JD|APOCALIPSE|AP";
        $lmin = "gênesis|gn|êxodo|ex|êx|levítico|lv|números|nm|deuteronômio|dt|josué|js|juízes|jz|rute|rt|1 samuel|I samuel|1sm|2 samual|II samuel|2sm|1 reia|I reis|1rs|II reis|2 reis|2rs|13|1cr|1 crônicas|2 crônicas|I crônicas|II crônicas|2cr|esdras|ed|neemias|ne|ester|et|jó|jó|salmos|sl|provérbios|pv|eclesiastes|ec|cântico dos cânticos|ct|isaías|is|jeremias|jr|lamentações de jeremias|lm|ezequiel|ez|daniel|dn|oséias|os|joel|jl|amós|am|obadias|ob|jonas|jn|miquéias|mq|naum|na|habacuque|hc|sofonias|sf|ageu|ag|zacarias|zc|malaquias|ml|mateus|mt|marcos|mc|lucas|lc|joão|jo|atos|at|romanos|rm|1 coríntios|I coríntios|1co|2 coríntios|II coríntios|2co|gálatas|gl|efésios|ef|filipenses|fp|colossenses|cl|I tessalonicenses|1ts|1 tessalonicenses|2 tessalonicenses|II tessalonicenses|2ts|1 timóteo|2 timóteo|I timóteo|1tm|II timóteo|2tm|tito|tt|filemom|fm|hebreus|hb|tiago|tg|I pedro|1pe|1 pedro|2 pedro|II pedro|2pe|1 joão|2 joão|3 joão|I joão|1jo|II joão|2jo|III joao|3jo|judas|jd|apocalipse|ap";
        $cap = "Gênesis|Gn|Êxodo|Ex|Êx|Levítico|Lv|Números|Nm|Deuteronômio|Dt|Josué|Js|Juízes|Jz|Rute|Rt|1 Samuel|I Samuel|1Sm|2 Samual|II Samuel|2Sm|1 Reia|I Reis|1Rs|II Reis|2 Reis|2Rs|13|1Cr|1 Crônicas|2 Crônicas|I Crônicas|II Crônicas|2Cr|Esdras|Ed|Neemias|Ne|Ester|Et|Jó|Jó|Salmos|Sl|Provérbios|Pv|Eclesiastes|Ec|Cântico dos Cânticos|Ct|Isaías|Is|Jeremias|Jr|Lamentações de Jeremias|Lm|Ezequiel|Ez|Daniel|Dn|Oséias|os|Joel|Jl|Amós|Am|Obadias|Ob|Jonas|Jn|Miquéias|Mq|Naum|na|Habacuque|Hc|Sofonias|Sf|Ageu|Ag|Zacarias|Zc|Malaquias|Ml|Mateus|Mt|Marcos|Mc|Lucas|Lc|João|Jo|Atos|At|Romanos|Rm|1 Coríntios|I Coríntios|1Co|2 Coríntios|II Coríntios|2Co|Gálatas|Gl|Efésios|Ef|Filipenses|Fp|Colossenses|Cl|I Tessalonicenses|1Ts|1 Tessalonicenses|2 Tessalonicenses|II Tessalonicenses|2Ts|1 Timóteo|2 Timóteo|I Timóteo|1Tm|II Timóteo|2tm|Tito|Tt|Filemom|Fm|Hebreus|Hb|Tiago|Tg|I Pedro|1Pe|1 Pedro|2 Pedro|II Pedro|2Pe|1 João|2 João|3 João|I João|1Jo|II João|2jo|III Joao|3Jo|Judas|Jd|Apocalipse|Ap";
        $livros = $lMai . "|" . $lmin . "|" . $cap;
        return $livros;
    }


     function getNumbernsExpression(){
        return "([0-9]{1,4})";
    }
     function getSeparatorExpression(){
        return  "( a | e |-| \- | | \: |\:  |\: |\:|\, |\,|\; |\.|\.\<br\> |\.\<br\>| )";
    }
