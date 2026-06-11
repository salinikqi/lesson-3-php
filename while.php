<?php
    // $age = 18;
    // if($age<20){
    // echo "you are under 25";
    // }else{
    //     echo "you are an adult";
    // }


    // $age = 18;
    // if(($age>18) && ($age<20)){
    //     echo "you are a teenager";
    // }

    $b = 10;
    $a = 50;

    // if ($a == $b){
    //     echo "a is equal to b";
    // } else {
    //     echo "a is not equal to b";
    // }

    // if($a == $b){
    //     echo "1";
    // }elseif($a>$b){
    //     echo "2";
    // }else{
    //     echo "3";
    // }

    // $age=15;

    // switch($age){
    //     case($age>=0 && $age<18):
    //         echo "you are a minor(0-18) <br>";
    //         break;
    //     case($age >= 18 && $age<=25):
    //         echo "you are young adult <br>";
    //         break;
    //     case($age >25):
    //         echo "you are an adult <br>";
    //     default:
    //         echo "ivalid age input";
    //         break;
    // }

    
$roli = "editor";

switch ($roli) {
    case "admin":
        echo "Keni qasje të plotë.";
        break;
    case "editor":
        echo "Mund të modifikoni përmbajtjen."; 
        break;
    case "autor":
        echo "Mund të shkruani artikuj.";
        break;
    default:
        echo "Qasje vetëm si mysafir.";
        break;
}


    
?>