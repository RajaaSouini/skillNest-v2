<?php 
try{
    $pdo = new PDO(
        'mysql:host=db;dbname=' . getenv('MYSQL_DATABASE') . ';charset=utf8mb4',
        'root', getenv('MYSQL_ROOT_PASSWORD'),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}catch(PDOException $e){
    die('Erreur de la connexion à la base de données');
}