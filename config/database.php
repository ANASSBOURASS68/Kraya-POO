<?php

$host = 'localhost';
$dbname = 'kari_location';
$user = 'root';
$password = 'An@ss123';

try{
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $user,
        $password
    );

    $sql = 'SELECT * FROM client';
    $result = $pdo->query($sql);
    $clients = $result->fetchAll(PDO::FETCH_ASSOC);

}catch(PDOException $e){
    echo "erreur : " . $e->getMessage();
}