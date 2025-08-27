<?php
function triangle($bottom, $height) {
    $answer = ($bottom * $height) / 2;
    echo "三角形の面積：$answer" . "<br />";
}

function quadrilateral($vertical, $beside) {
    $answer = $vertical * $beside;
    echo "四角形の面積：$answer" . "<br />";
}

function trapezoid($Upper_bottom, $bottom, $height) {
    $answer = ($Upper_bottom + $bottom) * $height / 2;
    echo "台形の面積：$answer";
}

triangle(2, 2);
quadrilateral(4, 4);
trapezoid(5, 7, 4);
