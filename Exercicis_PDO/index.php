
<html>
<head>
    <title>Filtre de ciutats per país</title>
</head>

<body>
    <h1>Filtre de ciutats per país</h1>


    <?php

        try {
            $hostname = "localhost";
            $dbname = "world";
            $username = "ibtissam";
            $pw = "ibtissam123";

            $pdo = new PDO("mysql:host=$hostname;dbname=$dbname", "$username", "$pw");

        } catch (PDOException $e) {
            echo "Error connectant a la BD: " . $e->getMessage() . "<br>";
            exit;
        }

        $query = $pdo->prepare("SELECT * FROM country;");
        $query->execute();

    ?>

    <form action="results.php" method="GET">

        <select name="codi_pais">

            <?php

                 $row = $query->fetch();

                while ($row) {
                    echo "<option value='".$row["Code"]."'>";
                    echo $row["Name"];
                    echo "</option>";

                    $row = $query->fetch();
                }

            ?>

        </select>

        <input type="submit" value="Filtrar">

    </form>

</body>
</html>
