<?php

require_once 'classes/Client.php';



$client1 = new Client("C09","Sara", "Amrani","0668385045");
$client2 = new Client("C09","Karim", "Bennani","0668385049");

echo $client1->nomComplet() . "<br>";
echo $client2->nomComplet();

?>

