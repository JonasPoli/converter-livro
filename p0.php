<?php


require 'reforma.php';

$dir = "./fase00/";
$dh  = opendir($dir);
while (false !== ($filename = readdir($dh))) {
    $files[] = $filename;
}

sort($files);
print_r($files);


// prever diversas ocorrências
     $lMai = "GÊNESIS|GN|ÊXODO|EX|LEVÍTICO|LV|NÚMEROS|NM|DEUTERONÔMIO|DT|JOSUÉ|JS|JUÍZES|JZ|RUTE|RT|1 SAMUEL|I SAMUEL|1SM|2 SAMUAL|II SAMUEL|2SM|1 REIA|I REIS|1RS|II REIS|2 REIS|2RS|13|1CR|1 CRÔNICAS|2 CRÔNICAS|I CRÔNICAS|II CRÔNICAS|2CR|ESDRAS|ED|NEEMIAS|NE|ESTER|ET|JÓ|JÓ|SALMOS|SL|PROVÉRBIOS|PV|ECLESIASTES|EC|CÂNTICO DOS CÂNTICOS|CT|ISAÍAS|IS|JEREMIAS|JR|LAMENTAÇÕES DE JEREMIAS|LM|EZEQUIEL|EZ|DANIEL|DN|OSÉIAS|OS|JOEL|JL|AMÓS|AM|OBADIAS|OB|JONAS|JN|MIQUÉIAS|MQ|NAUM|NA|HABACUQUE|HC|SOFONIAS|SF|AGEU|AG|ZACARIAS|ZC|MALAQUIAS|ML|MATEUS|MT|MARCOS|MC|LUCAS|LC|JOÃO|JO|ATOS|AT|ROMANOS|RM|1 CORÍNTIOS|I CORÍNTIOS|1CO|2 CORÍNTIOS|II CORÍNTIOS|2CO|GÁLATAS|GL|EFÉSIOS|EF|FILIPENSES|FP|COLOSSENSES|CL|I TESSALONICENSES|1TS|1 TESSALONICENSES|2 TESSALONICENSES|II TESSALONICENSES|2TS|1 TIMÓTEO|2 TIMÓTEO|I TIMÓTEO|1TM|II TIMÓTEO|2TM|TITO|TT|FILEMOM|FM|HEBREUS|HB|TIAGO|TG|I PEDRO|1PE|1 PEDRO|2 PEDRO|II PEDRO|2PE|1 JOÃO|2 JOÃO|3 JOÃO|I JOÃO|1JO|II JOÃO|2JO|III JOAO|3JO|JUDAS|JD|APOCALIPSE|AP";
     $lmin = "gênesis|gn|êxodo|ex|êx|levítico|lv|números|nm|deuteronômio|dt|josué|js|juízes|jz|rute|rt|1 samuel|I samuel|1sm|2 samual|II samuel|2sm|1 reia|I reis|1rs|II reis|2 reis|2rs|13|1cr|1 crônicas|2 crônicas|I crônicas|II crônicas|2cr|esdras|ed|neemias|ne|ester|et|jó|jó|salmos|sl|provérbios|pv|eclesiastes|ec|cântico dos cânticos|ct|isaías|is|jeremias|jr|lamentações de jeremias|lm|ezequiel|ez|daniel|dn|oséias|os|joel|jl|amós|am|obadias|ob|jonas|jn|miquéias|mq|naum|na|habacuque|hc|sofonias|sf|ageu|ag|zacarias|zc|malaquias|ml|mateus|mt|marcos|mc|lucas|lc|joão|jo|atos|at|romanos|rm|1 coríntios|I coríntios|1co|2 coríntios|II coríntios|2co|gálatas|gl|efésios|ef|filipenses|fp|colossenses|cl|I tessalonicenses|1ts|1 tessalonicenses|2 tessalonicenses|II tessalonicenses|2ts|1 timóteo|2 timóteo|I timóteo|1tm|II timóteo|2tm|tito|tt|filemom|fm|hebreus|hb|tiago|tg|I pedro|1pe|1 pedro|2 pedro|II pedro|2pe|1 joão|2 joão|3 joão|I joão|1jo|II joão|2jo|III joao|3jo|judas|jd|apocalipse|ap";
     $cap = "Gênesis|Gn|Êxodo|Ex|Êx|Levítico|Lv|Números|Nm|Deuteronômio|Dt|Josué|Js|Juízes|Jz|Rute|Rt|1 Samuel|I Samuel|1Sm|2 Samual|II Samuel|2Sm|1 Reia|I Reis|1Rs|II Reis|2 Reis|2Rs|13|1Cr|1 Crônicas|2 Crônicas|I Crônicas|II Crônicas|2Cr|Esdras|Ed|Neemias|Ne|Ester|Et|Jó|Jó|Salmos|Sl|Provérbios|Pv|Eclesiastes|Ec|Cântico dos Cânticos|Ct|Isaías|Is|Jeremias|Jr|Lamentações de Jeremias|Lm|Ezequiel|Ez|Daniel|Dn|Oséias|os|Os|Joel|Jl|Amós|Am|Obadias|Ob|Jonas|Jn|Miquéias|Mq|Naum|na|Habacuque|Hc|Sofonias|Sf|Ageu|Ag|Zacarias|Zc|Malaquias|Ml|Mateus|Mt|Marcos|Mc|Lucas|Lc|João|Jo|Atos|At|Romanos|Rm|1 Coríntios|I Coríntios|1Co|2 Coríntios|II Coríntios|2Co|Gálatas|Gl|Efésios|Ef|Filipenses|Fp|Colossenses|Cl|I Tessalonicenses|1Ts|1 Tessalonicenses|2 Tessalonicenses|II Tessalonicenses|2Ts|1 Timóteo|2 Timóteo|I Timóteo|1Tm|II Timóteo|2tm|Tito|Tt|Filemom|Fm|Hebreus|Hb|Tiago|Tg|I Pedro|1Pe|1 Pedro|2 Pedro|II Pedro|2Pe|1 João|2 João|3 João|I João|1Jo|II João|2jo|III Joao|3Jo|Judas|Jd|Apocalipse|Ap";
     $livros = $lMai . "|" . $lmin . "|" . $cap;



foreach ($files as $index => $file) {
    if ($file<> '.' && $file<>'..' && $file<>'.DS_Store') {
        var_dump($file);






        $ext = pathinfo($file, PATHINFO_EXTENSION);
        $filename = pathinfo($file, PATHINFO_FILENAME);
        $newFile = 'fase01/'.$filename .'.'. $ext;


        $resposta = file_get_contents($dir.$file);
        $resposta.='
';

        // remover espaço antes da quebra
        $resposta = preg_replace("/ \n/", "\n", $resposta);

        // remover quebra desnecessária
        $resposta = preg_replace("/vol\.\n([0-9]{1,4})/", "vol. $1", $resposta);
        $resposta = preg_replace("/cfr\.\n/", "cfr. ", $resposta);
        $resposta = preg_replace("/pag\.\n([0-9])/", "pag. $1", $resposta);
        $resposta = preg_replace("/pág\.\n([0-9])/", "pág. $1", $resposta);
        $resposta = preg_replace("/o\. c\.\n([0-9])/", "o.c. $1", $resposta);
        $resposta = preg_replace("/ v\.\n([0-9])/", " v. $1", $resposta);
        $resposta = preg_replace("/ \(v\.\n([0-9])/", " (v. $1", $resposta);
        $resposta = preg_replace("/Patrol\.\nLat\./", "Patrol. Lat.", $resposta);
        $resposta = preg_replace("/([a-z])\n([0-9]{1,4})/", "$1 $2", $resposta);
        $resposta = preg_replace("/([0-9]{1,4})\.\n([a-z])/", "$1. $2", $resposta);
        $resposta = preg_replace("/Ped\.\nLomb\./", "Ped. Lomb.", $resposta);
        $resposta = preg_replace("/Diction\.\nGrec/", "Diction. Grec", $resposta);
        $resposta = preg_replace("/Ant\.\nJud\./", "Ant. Jud.", $resposta);
        $resposta = preg_replace("/á-\nLo/", "á-Lo", $resposta);
        $resposta = preg_replace("/Patrol\. Lat.\nv\./", "Patrol. Lat. v.", $resposta);
        $resposta = preg_replace("/col\.\n([0-9]{1,4})/", "col. $1", $resposta);






        // Corrigir caracteres estranhos
        $resposta = str_replace('','"', $resposta);
        $resposta = str_replace('','"', $resposta);

        $resposta = preg_replace("/([0-9]{1,4}):([0-9]{1,4})\-\n([0-9]{1,4})/", "$1:$2-$3 ", $resposta);



        $resposta = str_replace("l.ª Tim.", '1TM', $resposta);
        $resposta = str_replace("2.ª Tim.", '2TM', $resposta);
        $resposta = str_replace("1.º Esd", 'ED', $resposta);
        $resposta = str_replace("2.º Esd", 'ED', $resposta);
        $resposta = str_replace("2.º Sam.", '2SM', $resposta);
        $resposta = str_replace("1.º Sam.", '1SM', $resposta);
        $resposta = str_replace("l.ª Cor.", '1CO', $resposta);
        $resposta = str_replace("1.ª João", '1JO', $resposta);
        $resposta = str_replace("2.ª Pe.", '2PE', $resposta);
        $resposta = str_replace("1.ª Pe.", '1PE', $resposta);
        $resposta = str_replace("2. ª Pe", '2PE', $resposta);
        $resposta = str_replace(" Gén ", ' GN ', $resposta);
        $resposta = str_replace(" Sof. ", ' SF ', $resposta);
        $resposta = str_replace(" Jud. ", ' JD ', $resposta);
        $resposta = str_replace("qü", 'qu', $resposta);
        $resposta = str_replace("2..º Reis,", '2RS', $resposta);
        $resposta = str_replace("Luc.: ", 'LC ', $resposta);
        $resposta = str_replace("Marc.:", 'MC ', $resposta);
        $resposta = str_replace("1.0 Reis", '1RS', $resposta);
        $resposta = str_replace("1.º Reis", '1RS', $resposta);
        $resposta = str_replace("2.º Reis", '2RS', $resposta);
        $resposta = str_replace("1.º Crôn", '1CR', $resposta);
        $resposta = str_replace("2.º Crôn", '2CR', $resposta);
        $resposta = str_replace("2 Sam.", '2SM', $resposta);
        $resposta = str_replace("2 Sam, ", '2SM ', $resposta);
        $resposta = str_replace("1.ª Cor.", '1CO ', $resposta);
        $resposta = str_replace("2.ª Cor.", '2CO ', $resposta);
        $resposta = str_replace("l.ª Cor,", '1CO ', $resposta);
        $resposta = str_replace("I Cor.", '1CO ', $resposta);
        $resposta = str_replace("2.º
Sam.", '2SM', $resposta);
        $resposta = str_replace("1.0
Reis", '1RS', $resposta);
        // começa com #
        // $resposta = preg_replace("/\n# (.*?)\n/", "\n\n#fonte $1 \n\n", $resposta);

        $resposta = preg_replace("/\nSABEDORIA DO EVANGELHO\n/", " ", $resposta);
        $resposta = preg_replace("/\nC. TORRES PASTORINO\n/", " ", $resposta);
        $resposta = preg_replace("/C\.\nTORRES PASTORINO/", "", $resposta);
        $resposta = preg_replace("/\nPágina [0-9]{1,4} de [0-9]{1,4}\n/", " ", $resposta);
        $resposta = preg_replace("/Página [0-9]{1,4} de [0-9]{1,4}\n/", "\n", $resposta);

        // quebras delinhas
        $resposta = preg_replace("/([α-ωΑ-Ω])\n([α-ωΑ-Ω])/", "$1 $2", $resposta);
        $resposta = preg_replace("/([a-záéíóúàèìòùâêîôûãõç])\n([a-záéíóúàèìòùâêîôûãõç])/", "$1 $2", $resposta);
        $resposta = preg_replace("/([a-záéíóúàèìòùâêîôûãõç])-\n([a-záéíóúàèìòùâêîôûãõç])/", "$1$2", $resposta);
        $resposta = preg_replace("/([A-ZÇÃÊÕÁÉÍÓÚÀÔÂÊ-])-\n([a-záéíóúàèìòùâêîôûãõç])/", "$1$2", $resposta);
        $resposta = preg_replace("/- (.*?)\n-/", "- $1 - $2", $resposta);
        $resposta = preg_replace("/\"(.*?)\n\"/", " \"$1\" ", $resposta);
        $resposta = preg_replace("/\((.*?)\n=(.*?)\)/", " ($1 = $2) ", $resposta);
        $resposta = preg_replace("/\.º\n/", ".º", $resposta);
        $resposta = preg_replace("/\)\n,/", "), ", $resposta);

        // versículos
        //$resposta = preg_replace("/\(([0-9]{1,4})\:([0-9]{1,4})\-([0-9]{1,4})\)/", "$1:$2-$3", $resposta);
        //$resposta = preg_replace("/\(([0-9]{1,4})\:([0-9]{1,4})\)/", "$1:$2", $resposta);


        // nomes dos livros bíblicos
        $resposta = str_replace('Jo.', 'JO ', $resposta);
        $resposta = str_replace('Luc. ', 'LC ', $resposta);
        $resposta = str_replace('Ef. ', 'EF ', $resposta);
        $resposta = str_replace('Is. ', 'IS ', $resposta);
        $resposta = str_replace('Is.', 'IS ', $resposta);
        $resposta = str_replace('Rom. ', 'RM ', $resposta);
        $resposta = str_replace('Rom. ', 'RM ', $resposta);
        $resposta = str_replace('. º Reis', ' Reis', $resposta);
        $resposta = preg_replace("/Prov\.(|,|, | |\n|\. )([0-9]{1,4})/", "PV $2", $resposta);
        $resposta = preg_replace("/Núm\.(|,|, | |\n|\. )([0-9]{1,4})/", "NM $2", $resposta);
        $resposta = preg_replace("/Num\.(|,|, | |\n|\. )([0-9]{1,4})/", "NM $2", $resposta);
        $resposta = preg_replace("/Gen\.(|,|, | |\n|\. )([0-9]{1,4})/", "GN $2", $resposta);
        $resposta = preg_replace("/Gên\.(|,|, | |\n|\. )([0-9]{1,4})/", "GN $2", $resposta);
        $resposta = preg_replace("/Gên\.(|,|, | |\n|\. )([0-9]{1,4})/", "GN $2", $resposta);
        $resposta = preg_replace("/Êx\.(|,|, | |\n|\. )([0-9]{1,4})/", "EX $2", $resposta);
        $resposta = preg_replace("/Ex\.(|,|, | |\n|\. )([0-9]{1,4})/", "EX $2", $resposta);
        $resposta = preg_replace("/Deut\.(|,|, | |\n|\. )([0-9]{1,4})/", "DT $2", $resposta);
        $resposta = preg_replace("/Lev\.(|,|, | |\n|\. )([0-9]{1,4})/", "LV $2", $resposta);
        $resposta = preg_replace("/Ecle\.(|,|, | |\n|\. )([0-9]{1,4})/", "EC $2", $resposta);
        $resposta = preg_replace("/Ecli\.(|,|, | |\n|\. )([0-9]{1,4})/", "EC $2", $resposta);
        $resposta = preg_replace("/Jos\.(|,|, | |\n|\. )([0-9]{1,4})/", "JS $2", $resposta);
        $resposta = preg_replace("/Isaías(|,|, | |\n|\. )([0-9]{1,4})/", "IS $2", $resposta);
        $resposta = preg_replace("/Jer\.(|,|, | |\n|\. )([0-9]{1,4})/", "JR $2", $resposta);
        $resposta = preg_replace("/Luc\.(|,|, | |\n|\. )([0-9]{1,4})/", "LC $2", $resposta);
        $resposta = preg_replace("/1\. ºSam\.(|,|, | |\n|\. )([0-9]{1,4})/", "1SM $2", $resposta);
        $resposta = preg_replace("/2\.º\nSam\. ([0-9]{1,4})/", "2SM $2", $resposta);
        $resposta = preg_replace("/2\. ºSam\.(|,|, | |\n|\. )([0-9]{1,4})/", "2SM $2", $resposta);
        $resposta = preg_replace("/1 Sam\.(|,|, | |\n|\. )([0-9]{1,4})/", "1SM $2", $resposta);
        $resposta = preg_replace("/2 Sam\.(|,|, | |\n|\. )([0-9]{1,4})/", "2SM $2", $resposta);
        $resposta = preg_replace("/1 Crôn\.(|,|, | |\n|\. )([0-9]{1,4})/", "1CR $2", $resposta);
        $resposta = preg_replace("/2 Crôn\.(|,|, | |\n|\. )([0-9]{1,4})/", "2CR $2", $resposta);
        $resposta = preg_replace("/1\. 0 Reis(|,|, | |\n|\. )([0-9]{1,4})/", "1RS $2", $resposta);
        $resposta = preg_replace("/1\.º Reis(|,|, | |\n|\. )([0-9]{1,4})/", "1RS $2", $resposta);
        $resposta = preg_replace("/2\.º Reis(|,|, | |\n|\. )([0-9]{1,4})/", "2RS $2", $resposta);
        $resposta = preg_replace("/1 Reis(|,|, | |\n|\. )([0-9]{1,4})/", "1RS $2", $resposta);
        $resposta = preg_replace("/2 Reis(|,|, | |\n|\. )([0-9]{1,4})/", "2RS $2", $resposta);
        $resposta = preg_replace("/2\. 0 Reis(|,|, | |\n|\. )([0-9]{1,4})/", "2RS $2", $resposta);
        $resposta = preg_replace("/1\. 0 Reis\.(|,|, | |\n|\. )([0-9]{1,4})/", "1RS $2", $resposta);
        $resposta = preg_replace("/2\. 0 Reis\.(|,|, | |\n|\. )([0-9]{1,4})/", "2RS $2", $resposta);
        $resposta = preg_replace("/1\. º Reis,(|,|, | |\n|\. )([0-9]{1,4})/", "1RS $2", $resposta);
        $resposta = preg_replace("/2\. º Reis,(|,|, | |\n|\. )([0-9]{1,4})/", "2RS $2", $resposta);
        $resposta = preg_replace("/Tob\.(|,|, | |\n|\. )([0-9]{1,4})/", "2CR $2", $resposta);
        $resposta = preg_replace("/Zac\.(|,|, | |\n|\. )([0-9]{1,4})/", "ZC $2", $resposta);
        $resposta = preg_replace("/Ezeq\.(|,|, | |\n|\. )([0-9]{1,4})/", "EZ $2", $resposta);
        $resposta = preg_replace("/Dan\.(|,|, | |\n|\. )([0-9]{1,4})/", "DN $2", $resposta);
        $resposta = preg_replace("/Mal\.(|,|, | |\n|\. )([0-9]{1,4})/", "ML $2", $resposta);
        $resposta = preg_replace("/Job(|,|, | |\n|\. )([0-9]{1,4})/", "JÓ $2", $resposta);
        $resposta = preg_replace("/Mat\.(|,|, | |\n|\. )([0-9]{1,4})/", "MT $2", $resposta);
        $resposta = preg_replace("/Mt\.(|,|, | |\n|\. )([0-9]{1,4})/", "MT $2", $resposta);
        $resposta = preg_replace("/Mart\.(|,|, | |\n|\. )([0-9]{1,4})/", "MT $2", $resposta);
        $resposta = preg_replace("/Mat \.(|,|, | |\n|\. )([0-9]{1,4})/", "MT $2", $resposta);
        $resposta = preg_replace("/Mat (|,|, | |\n|\. )([0-9]{1,4})/", "MT $2", $resposta);
        $resposta = preg_replace("/Mat\. : \.(|,|, | |\n|\. )([0-9]{1,4})/", "MT $2", $resposta);
        $resposta = preg_replace("/Mateus(|,|, | |\n|\. )([0-9]{1,4})/", "MT $2", $resposta);
        $resposta = preg_replace("/Mr\.(|,|, | |\n|\. )([0-9]{1,4})/", "MC $2", $resposta);
        $resposta = preg_replace("/Marcos(|,|, | |\n|\. )([0-9]{1,4})/", "MC $2", $resposta);
        $resposta = preg_replace("/Marc\.(|,|, | |\n|\. )([0-9]{1,4})/", "MC $2", $resposta);
        $resposta = preg_replace("/Marc\. :\.(|,|, | |\n|\. )([0-9]{1,4})/", "MC $2", $resposta);
        $resposta = preg_replace("/Marc\.:\.(|,|, | |\n|\. )([0-9]{1,4})/", "MC $2", $resposta);
        $resposta = preg_replace("/Lucas(|,|, | |\n|\. )([0-9]{1,4})/", "LC $2", $resposta);
        $resposta = preg_replace("/Luc(|,|, | |\n|\. )([0-9]{1,4})/", "LC $2", $resposta);
        $resposta = preg_replace("/At\.(|,|, | |\n|\. )([0-9]{1,4})/", "AT $2", $resposta);
        $resposta = preg_replace("/Atos(|,|, | |\n|\. )([0-9]{1,4})/", "AT $2", $resposta);
        $resposta = preg_replace("/Atas(|,|, | |\n|\. )([0-9]{1,4})/", "AT $2", $resposta);
        $resposta = preg_replace("/João(|,|, | |\n|\. )([0-9]{1,4})/", "JO $2", $resposta);
        $resposta = preg_replace("/Ps\.(|,|, | |\n|\. )([0-9]{1,4})/", "SL $2", $resposta);
        $resposta = preg_replace("/Col.(|,|, | |\n|\. )([0-9]{1,4})/", "CL $2", $resposta);
        $resposta = preg_replace("/1 Cor\.(|,|, | |\n|\. )([0-9]{1,4})/", "1CO $2", $resposta);
        $resposta = preg_replace("/1 Cor(|,|, | |\n|\. )([0-9]{1,4})/", "1CO $2", $resposta);
        $resposta = preg_replace("/1\nCor\.(|,|, | |\n|\. )([0-9]{1,4})/", "1CO $2", $resposta);
        $resposta = preg_replace("/2\nCor\.(|,|, | |\n|\. )([0-9]{1,4})/", "2CO $2", $resposta);
        $resposta = preg_replace("/2 Cor\.(|,|, | |\n|\. )([0-9]{1,4})/", "2CO $2", $resposta);
        $resposta = preg_replace("/2 Cor(|,|, | |\n|\. )([0-9]{1,4})/", "2CO $2", $resposta);
        $resposta = preg_replace("/Heb\.(|,|, | |\n|\. )([0-9]{1,4})/", "HB $2", $resposta);
        $resposta = preg_replace("/Hebr\.(|,|, | |\n|\. )([0-9]{1,4})/", "HB $2", $resposta);
        $resposta = preg_replace("/1\. ª Tess\.(|,|, | |\n|\. )([0-9]{1,4})/", "1TS $2", $resposta);
        $resposta = preg_replace("/1\. ª Tess\.(|,|, | |\n|\. )([0-9]{1,4})/", "2TS $2", $resposta);
        $resposta = preg_replace("/1 Ped\.(|,|, | |\n|\. )([0-9]{1,4})/", "1PE $2", $resposta);
        $resposta = preg_replace("/2 Ped\.(|,|, | |\n|\. )([0-9]{1,4})/", "2PE $2", $resposta);
        $resposta = preg_replace("/1 Pe\.(|,|, | |\n|\. )([0-9]{1,4})/", "1PE $2", $resposta);
        $resposta = preg_replace("/2 Pe\.(|,|, | |\n|\. )([0-9]{1,4})/", "2PE $2", $resposta);
        $resposta = preg_replace("/1 Jo\.(|,|, | |\n|\. )([0-9]{1,4})/", "1JO $2", $resposta);
        $resposta = preg_replace("/2 Jo\.(|,|, | |\n|\. )([0-9]{1,4})/", "2JO $2", $resposta);
        $resposta = preg_replace("/3 Jo\.(|,|, | |\n|\. )([0-9]{1,4})/", "3JO $2", $resposta);
        $resposta = preg_replace("/1 Tim\.(|,|, | |\n|\. )([0-9]{1,4})/", "1TM $2", $resposta);
        $resposta = preg_replace("/2 Tim\.(|,|, | |\n|\. )([0-9]{1,4})/", "2TM $2", $resposta);
        $resposta = preg_replace("/Fil\.(|,|, | |\n|\. )([0-9]{1,4})/", "FP $2", $resposta);
        $resposta = preg_replace("/1 Tess\.(|,|, | |\n|\. )([0-9]{1,4})/", "1TS $2", $resposta);
        $resposta = preg_replace("/2 Tess\.(|,|, | |\n|\. )([0-9]{1,4})/", "2TS $2", $resposta);
        $resposta = preg_replace("/1 Tim(|,|, | |\n|\. )([0-9]{1,4})/", "1TM $2", $resposta);
        $resposta = preg_replace("/2 Tim(|,|, | |\n|\. )([0-9]{1,4})/", "2TM $2", $resposta);
        $resposta = preg_replace("/1 Tim\.(|,|, | |\n|\. )([0-9]{1,4})/", "1TM $2", $resposta);
        $resposta = preg_replace("/2 Tim\.(|,|, | |\n|\. )([0-9]{1,4})/", "2TM $2", $resposta);
        $resposta = preg_replace("/I Tim\.(|,|, | |\n|\. )([0-9]{1,4})/", "1TM $2", $resposta);
        $resposta = preg_replace("/Tit\.(|,|, | |\n|\. )([0-9]{1,4})/", "TT $2", $resposta);
        $resposta = preg_replace("/Gál\.(|,|, | |\n|\. )([0-9]{1,4})/", "GL $2", $resposta);
        $resposta = preg_replace("/Filip\.(|,|, | |\n|\. )([0-9]{1,4})/", "FP $2", $resposta);
        $resposta = preg_replace("/Apoc\.(|,|, | |\n|\. )([0-9]{1,4})/", "AP $2", $resposta);
        $resposta = preg_replace("/Salmo(|,|, | |\n|\. )([0-9]{1,4})/", "SL $2", $resposta);




        // Corrigir referencias erradas

        $resposta = preg_replace("/(".$livros.")\n([0-9]{1,4})/", "$1 $2", $resposta);


// Mc 3:20-21 e 31-35
        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4})-([0-9]{1,4})(, |;|,| e )([0-9]{1,4})-([0-9]{1,4})/", "$1 $2:$3-$4$5 $1 $2:$6-$7", $resposta);

        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4})(;|,| e) ([0-9]{1,4}):([0-9]{1,4})(;|,| e) ([0-9]{1,4}):([0-9]{1,4})(;|,| e) ([0-9]{1,4}):([0-9]{1,4})(;|,| e) ([0-9]{1,4}):([0-9]{1,4})/", "$1 $2:$3$4 $1 $5:$6$7 $1 $8:$9$10 $1 $11:$12$13 $1 $14:$15", $resposta);
        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4})(;|,| e) ([0-9]{1,4}):([0-9]{1,4})(;|,| e) ([0-9]{1,4}):([0-9]{1,4})(;|,| e) ([0-9]{1,4}):([0-9]{1,4})/", "$1 $2:$3$4 $1 $5:$6$7 $1 $8:$9$10 $1 $11:$12$13", $resposta);
        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4})(;|,| e) ([0-9]{1,4}):([0-9]{1,4})(;|,| e) ([0-9]{1,4}):([0-9]{1,4})/", "$1 $2:$3$4 $1 $5:$6$7 $1 $8:$9$10", $resposta);
        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4})(;|,| e) ([0-9]{1,4}):([0-9]{1,4})/", "$1 $2:$3$4 $1 $5:$6$7", $resposta);

        // LC 2:33,41,43 e 48
        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4})(;|,| e )([0-9]{1,4})(;|,| e )([0-9]{1,4})(;|,| e )([0-9]{1,4})(;|,| e )([0-9]{1,4})/", "$1 $2:$3$4 $1 $2:$5$6 $1 $2:$7$8 $1 $2:$9$10 $1 $2:$9$11", $resposta);
        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4})(;|,| e )([0-9]{1,4})(;|,| e )([0-9]{1,4})(;|,| e )([0-9]{1,4})/", "$1 $2:$3$4 $1 $2:$5$6 $1 $2:$7$8 $1 $2:$9$10", $resposta);
        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4})(;|,| e )([0-9]{1,4})(;|,| e )([0-9]{1,4})/", "$1 $2:$3$4 $1 $2:$5$6 $1 $2:$7$8", $resposta);

        // Salmos 34:10-11 e 107:9
        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4})-([0-9]{1,4})(; |;|,| e )([0-9]{1,4}):([0-9]{1,4})/", "$1 $2:$3-$4$5 $1 $6:$7", $resposta);


        // MT 11-25-30
        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4})-([0-9]{1,4})-([0-9]{1,4})/", "$1 $2:$3", $resposta);

        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4}) e ([0-9]{1,4}):([0-9]{1,4})-([0-9]{1,4})/", "$1 $2:$3; $1 $4:$5-$6", $resposta);
        $resposta = preg_replace("/\((".$livros.") ([0-9]{1,4}):([0-9]{1,4}); ([0-9]{1,4}):([0-9]{1,4})/", "($1 $2:$3; $1 $4:$5", $resposta);
        $resposta = preg_replace("/\((".$livros.") ([0-9]{1,4}):([0-9]{1,4}) e ([0-9]{1,4}):([0-9]{1,4})/", "($1 $2:$3 e $1 $4:$5", $resposta);
        $resposta = preg_replace("/\((".$livros.") ([0-9]{1,4}):([0-9]{1,4})-([0-9]{1,4}); ([0-9]{1,4}):([0-9]{1,4})/", "($1 $2:$3-$4; $1 $5:$6", $resposta);
        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4}); ([0-9]{1,4}):([0-9]{1,4})/", "$1 $2:$3; $1 $4:$5", $resposta);
        $resposta = preg_replace("/(".$livros.") \(([0-9]{1,4}):([0-9]{1,4})\)/", "$1 ($1 $2:$3)", $resposta);

        //MT 24:22, 24,31;
        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4})(, |;|,| e )([0-9]{1,4})(, |;|,| e )([0-9]{1,4})/", "$1 $2:$3$4 $1 $2:$5$6 $1 $2:$7", $resposta);

        // Luc. 5:15 e 44
        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4})(, |;|,| e )([0-9]{1,4})/", "$1 $2:$3$4 $1 $2:$5", $resposta);

        // MC 1:14-15 e 39
        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4})-([0-9]{1,4})(, |;|,| e )([0-9]{1,4})/", "$1 $2:$3-$4$5 $1 $2:$6", $resposta);


        //João.11:1-16
        $resposta = preg_replace("/(".$livros.")\.([0-9]{1,4}):([0-9]{1,4})/", "$1 $2:$3", $resposta);

        $resposta = preg_replace("/(".$livros.") ([0-9]{1,4}):([0-9]{1,4})\,\n([0-9]{1,4})/", "$1 $2:$3-$4", $resposta);
        $resposta = preg_replace("/([0-9]{1,4}):([0-9]{1,4})\;\n([0-9]{1,4})\:([0-9]{1,4})/", "$1:$2; $3:$4", $resposta);
        $resposta = preg_replace("/([0-9]{1,4}):([0-9]{1,4})\;\n(".$livros.")/", "$1:$2; $3", $resposta);


        $resposta = preg_replace("/([0-9]{1,4}): ([0-9]{1,4})/", "$1:$2", $resposta);



        $resposta = str_replace(': ', ':', $resposta);


        // Corrigir parênteses

        //{prosopopeia)
        $resposta = preg_replace("/\{(.*?)\)/", " ($1) ", $resposta);
        $resposta = preg_replace("/\((.*?)\}/", " ($1) ", $resposta);





        // Exclusivo para o livro do Sabedoria
        $resposta = preg_replace("/ \(cfr\.\n/", " (cfr. ", $resposta);

        $resposta = preg_replace("/\n([0-9]{1,4})/", "\n\n\n$1", $resposta);
        $resposta = preg_replace("/\n(".$livros.") ([0-9]{1,4}):([0-9]{1,4})\n/", "\n\n\n#fonte $1 $2:$3\n\n\n", $resposta);
        $resposta = preg_replace("/\n(".$livros.") ([0-9]{1,4}):([0-9]{1,4})-([0-9]{1,4})\n/", "\n\n\n#fonte $1 $2:$3-$4\n\n\n", $resposta);


        // quebrar em listas de versículos
        $resposta = preg_replace("/\;\n(".$livros.") ([0-9]{1,4})/", "; $1 $2", $resposta);

        // Quebra de linha
        $resposta = preg_replace("/(\")\n([a-záéíóúàèìòùâêîôûãõç])/", "$1 $2", $resposta);
        $resposta = preg_replace("/(\?)\n([a-záéíóúàèìòùâêîôûãõç])/", "$1 $2", $resposta);
        $resposta = preg_replace("/(\?)\n([a-záéíóúàèìòùâêîôûãõç])/", "$1 $2", $resposta);
        $resposta = preg_replace("/(\!)\n([a-záéíóúàèìòùâêîôûãõç])/", "$1 $2", $resposta);
        $resposta = preg_replace("/([a-záéíóúàèìòùâêîôûãõç])\n([a-záéíóúàèìòùâêîôûãõç])/", "$1 $2", $resposta);
        $resposta = preg_replace("/(:)\n(\")/", "$1 $2", $resposta);
        $resposta = preg_replace("/([a-záéíóúàèìòùâêîôûãõç])\n(\()/", "$1 $2", $resposta);
        $resposta = preg_replace("/,\n\"/", "$1 $2", $resposta);


        $resposta = preg_replace("/\n([0-9]{1,4})\.(.*?)\n(.*?)\n(.*?)\n(.*?)\n(.*?)\n([0-9]{1,4})/", "\n$1. $2 $3 $4 $5 $6\n$7", $resposta);
        $resposta = preg_replace("/\n([0-9]{1,4})\.(.*?)\n(.*?)\n(.*?)\n(.*?)\n([0-9]{1,4})/", "\n$1. $2 $3 $4 $5\n$6", $resposta);




        $resposta = preg_replace("/\n([0-9]{1,4})\. (.*?)/", "\n$1. $2", $resposta);

        // Colocar subtitulos versculos
        $resposta = preg_replace("/\n#fonte (".$livros.") ([0-9]{1,4})\:([0-9]{1,4})\-([0-9]{1,4})\n/", "\n### $1 $2:$3-$4", $resposta);
        $resposta = preg_replace("/\n#fonte (".$livros.") ([0-9]{1,4})\:([0-9]{1,4})\n/", "\n### $1 $2:$3", $resposta);


        // adicionar /n nas quebras
        $resposta = preg_replace("/\<br\>/", "<br>\n", $resposta);

        // quebrar em linhas que parecem versículos
        // quebrar versículos em nova linha
        $resposta = preg_replace("/\n([0-9]{1,4})\. (.*?){5,300}/", "\n\n\n\n#c1 $1. $2", $resposta);



        $resposta = preg_replace("/\*\n\* \*/", "* * *", $resposta);






        $handle = fopen($newFile, 'w') or die('Cannot open file:  ' . $newFile);
        fwrite($handle, $resposta);
        echo PHP_EOL . ' Arquivo criado com sucesso: ' . $newFile . PHP_EOL;

    }
}
