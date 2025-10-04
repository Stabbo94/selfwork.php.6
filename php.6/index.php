<?php

for($n=1; $n<=100; ++$n){
    
    if($n%5 === 0 && $n%3 === 0){
        echo "HACKADEMY \n";    
    } else if ($n%5 === 0){
        echo "JAVASCRIPT \n";
    } else if ($n%3 === 0){
        echo "PHP \n";   
    } else {
        echo $n . "\n";
    }
};

?>