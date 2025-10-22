<?php
    $temp = 40;
    $cloudy = false;

    // if ($temp < 0 || $temp > 30) {
    //     echo "The weather is bad.</br>";
    // }
    // else{
    //     echo "The weather is good.</br>";
    // }

    if (!$cloudy) {
        echo "The sky is clear.</br>";
    }
    else{
        echo "The sky is cloudy.</br>";
    }

//


    $age = 12;
    $citizen = true;

    // if ($age >= 18 && $citizen) {
    //     echo "You can vote.</br>";
    // }
    // else{
    //     echo "You cannot vote.</br>";
    // }

    if(!$age >= 18 || !$citizen) {
        echo "You cannot vote.</br>";
    }
    else{
        echo "You can vote.</br>";
    }

    //


    $child = true;
    $senior = false;
    $ticket = true;

    if ($child || $senior) {
        $ticket = 10;
    }
    else{
        $ticket = 20;
    }

    echo "The ticket cost is: \${$ticket}</br>";
?>