
<?php

    header('Content-Type: application/json; charset=utf-8');

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=world","ibtissam", "ibtissam123");
    } catch (PDOException $e) {
        echo "Error connectant a la BD: " . $e->getMessage();
        exit;
    }

    $city = $_POST["city"];
    $country = $_POST["country"];

    if ($city) {

        $query = $pdo->prepare("SELECT city.Name AS city,
                                country.Name AS country
                                FROM city
                                JOIN country ON city.CountryCode = country.Code
                                WHERE city.Name LIKE ?;");

        $query->execute(array("%".$city."%"));

    }
    else if ($country) {

        $query = $pdo->prepare("SELECT city.Name AS city,
                                country.Name AS country
                                FROM city
                                JOIN country ON city.CountryCode = country.Code
                                WHERE country.Name LIKE ?;");

        $query->execute(array("%".$country."%"));

    }

    $row = $query->fetch();

    $resultat = array();

    while ($row) {
        $resultat[] = $row;
        $row = $query->fetch();
    }

    echo json_encode($resultat, JSON_UNESCAPED_UNICODE);

?>