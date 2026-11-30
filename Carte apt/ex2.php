
<?php

function etoile($n){
    $str="";
    for ($i=1;$i<=$n;$i++){
        $str=$str."*";
    }
    return $str; 
                    }
print(etoile(3));
echo("<br>");

function etoile_b($n,$m){
    $str="";
    for ($i=$n-$m;$i>=1;$i--){
        $str=$str."&nbsp";
    }
    for ($i=$m;$i>=1;$i--){
        $str=$str."*";
    
                    }
                return $str;
                }
print(etoile_b(10,3));
echo "<br>###################";
print(etoile(3));
echo("<br>");

function carre($n){
    for ($i=0;$i<$n;$i++){
        $j=0;
        $str="";
        while ($j<$n){
                $str=$str."*";
                $j++;
                }
        $str=$str."<br>";
        }
        return $str;
    }

print("carré<br>".carre(3));

function triangle($n){
    $str="";
    for ($i=$n;$i>=1;$i--){
        $li=etoile($i);
        $str=$str.$li."<br>";
    
    }
    return $str;

}
echo "<br><br>";
print(triangle(10));

function diament($n){
    $str="";
    for ($i=1;$i<=$n-1;$i++){
        $li=etoile_b($n,$i);
        $str=$str.$li."<br>";
    
    }
    for ($i=$n;$i>=1-1;$i--){
        $li=etoile_b($n,$i);
        $str=$str.$li."<br>";
    
    }
    
    
    
    return $str;

}
print(diament(10));



?>