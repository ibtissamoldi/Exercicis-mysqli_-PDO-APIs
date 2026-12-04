
<?php

    header('Content-Type: application/json; charset=utf-8');

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=world","ibtissam", "ibtissam123");
    } catch (PDOException $e) {
        echo "Error connectant a la BD: " . $e->getMessage();
        exit;
    }

    $nom_ciutat = $_POST["city"];
    $codi_pais = $_POST["country"];
    $poblacio = $_POST["population"];

    $query = $pdo->prepare("INSERT INTO city
                            (Name, CountryCode, Population)
                            VALUES (?, ?, ?);");

    $resultat = $query->execute(array($nom_ciutat,$codi_pais,$poblacio));

    if ($resultat) {
        echo json_encode(array("success" => true));
    }
    else {
        echo json_encode(array("success" => false));
    }

?>
