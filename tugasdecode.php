<?php
$priceobj= '{"Nasi Goreng":15000,"Mi Ayam":15000,"Es Teh":4000}';

$obj = json_decode($priceobj);

echo $obj->Peter;
echo $obj->Ben;
echo $obj->Joe;

?>
