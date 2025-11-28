<?php
//creamos variables
    $host = 'localhost';
    $port ='5432';
    $dbname ='people';
    $user = 'postgres';
    $pass = '1234';

    try {
        $dsn ="pgsql:host=$host;port=$port;dbname=$dbname;";
        //pusimos una nueva variable (pdo)
        $pdo = new PDO($dsn, $user,$pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        echo 'Conexión establecida con $dbname';
    } catch (PDOException $e) {
    echo "Falló la conexión con $dbname: " .$e->getMessage();
    }
    ?>