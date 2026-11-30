<?php
$L = array(1, 2, 5, 3, 7, 4,9);

function maximum($liste) {
    $len = count($liste);
    $maxi = $liste[0];
    

    for ($i = 1; $i < $len; $i++) {
        if ($liste[$i] > $maxi) {
            $maxi = $liste[$i];
        }
    }

    return $maxi;
}

// Call the function
//print maximum($L); 



function max_double($L,$chiffre){
    $len = count($L);
    

    $maxi = $L[0];
    for ($i = 1; $i < $len; $i++) {
        if ($L[$i] > $maxi && $L[$i]<=$chiffre ) {
            $maxi = $L[$i];
        }
}
return $maxi;
}

print(max_double($L,6));
echo "<br>";
function min_double($L,$chiffre){
    $len = count($L);
    $min = 9999;
    
    for ($i = 1; $i < $len; $i++) {
        if ($L[$i]>=$chiffre && $L[$i] < $min ) {
            $min = $L[$i];
        }
}
return $min;
}

print(min_double($L,6))


?>