<?php


    $img = imagecreatefromjpeg("1621009729-c.jpeg");
    $white = imagecolorallocate($img, 255, 255, 255);
    imagecolortransparent($img, $white);
    imagepng($img,'imagemexemploalterada.png');