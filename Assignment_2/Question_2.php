<?php $char = readline("enter a char:");
if ($char === "a" ||  $char ==="A" || $char === "e" || $char ==="E" || $char === "i" || $char === "I" || $char === "o" || $char === "O" || $char === "U" ||  $char ==="u" ){
    echo "vowel";
 } else {
    echo "consonant" ;
 }
 ?> 
 <!-- other why  -->
  <?php
$char = readline("enter a char: ");
if (in_array(strtolower($char), ["a","e","i","o","u"])) {
    echo "vowel";
} else {
    echo "consonant";
}
?>
