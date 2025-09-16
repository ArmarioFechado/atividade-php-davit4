<?php
$dineros = [
    10, 20, 30, 40
];
$total = 0;
for($i = 0; $i < 4 ; $i++){
    $total += $dineros[$i];
};
echo $total;
?>