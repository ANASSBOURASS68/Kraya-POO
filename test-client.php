<?php

require_once 'classes/Client.php';



// $client1 = new Client("C09","Sara", "Amrani","0668385045");
// $client2 = new Client("C09","Karim", "Bennani","0668385049");

// echo $client1->nomComplet() . "<br>";
// echo $client2->nomComplet();

try{
$client1 = new client("C01","Anass","bourass","0699843491","anass@gmail.com");

}catch(Exception $e){
echo $e->getMessage();
}
echo $client1->getNom()."<br>";
echo $client1->getTele();
echo $client1->getEmail();





?>

