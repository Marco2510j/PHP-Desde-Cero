<?php
    //operador logico and
    print(true && true); //true
    echo "<hr>";
    var_dump(true && false);//false
    echo "<hr>";
    var_dump(false && false);//false
    echo "<hr>";
    var_dump(false && true);//false
    //Operador logioco or
    var_dump(true || true);// true
    echo "<hr>";
    var_dump(true || false);// true
    echo "<hr>";
    var_dump(false || true);// true
    echo "<hr>";
    var_dump(false || false);// false
    echo "<hr>";
    //Operador xor
    var_dump(true xor true);// false
    echo "<hr>";
    var_dump(true xor false);// true
    echo "<hr>";
    var_dump(false xor true);// true
    echo "<hr>";
    var_dump(false xor false);// false
    echo "<hr>";
    //Operador not o negacion
    var_dump(!true);//false
    echo "<hr>";
    var_dump(!false);//true
?>