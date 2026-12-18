<?php
function hitungsks ($jml_sks, $biaya_sks){
    $total = $jml_sks * $biaya_sks;
    return $total;
}

$edho = hitungsks(10, 8000);
$labubu = hitungsks(20, 9000);

echo $edho;
echo $labubu;