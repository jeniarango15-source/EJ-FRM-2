<?php
    require './utils/db.php';
    $fn = $_POST['full-name']//este dato debe llamarse igual como lo puase en el cliente

    try {
        $q ="INSERT INTO public.person(full_name) VALUES (:fn);";
    $stm = $pdo->prepare($q);
    $stmt = $execute(["fn" => $fn]);
    echo json_encode(
    [
        "success" => true,
        "message" => "Created O.K"
    ]
    )
    } catch (PDOException $e) {
        echo json_encode(
    [
        "success" => false,
        "message" => $e->getMessage()
    ]
    );
}
?>