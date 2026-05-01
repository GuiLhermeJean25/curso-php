<?php

echo "25.26 <br>";
echo "25,26 <br>"; // dados com , não são tratados como casas decimais

if(is_float(25.26)){
    echo "É um float 1"; //Verifica se é um float
}

if(is_float(25,26)){
    echo "É um float 2";
}

if(is_float(25.256)){
    echo "É um float 3";
}