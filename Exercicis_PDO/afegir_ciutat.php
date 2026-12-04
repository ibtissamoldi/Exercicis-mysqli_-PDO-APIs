
<!DOCTYPE html>
<html>
<head>
    <title>Afegir ciutat</title>
</head>

<body>

    <h1>Afegir ciutat</h1>

    <?php

        try {
            $hostname = "localhost";
            $dbname = "world";
            $username = "ibtissam";
            $pw = "ibtissam123";

            $pdo = new PDO("mysql:host=$hostname;dbname=$dbname","$username", "$pw");

        } catch (PDOException $e) {
            echo "Error connectant a la BD: " . $e->getMessage() . "<br>";
            exit;
        }

        if(isset($_POST["nom_ciutat"]))
        {
            $codi_pais = $_POST["codi_pais"];
            $nom_ciutat = $_POST["nom_ciutat"];
            $poblacio = $_POST["poblacio"];

            $query = $pdo->prepare("SELECT * FROM city WHERE Name = ? AND CountryCode = ?;");

            $query->execute(array($nom_ciutat, $codi_pais));

            $fila = $query->fetch();

            if ($fila) {
                echo '<div class="missatge"> Aquesta ciutat ja existeix en aquest país </div>';
            }
            else
            {

                $query = $pdo->prepare("INSERT INTO city(Name, CountryCode, Population) VALUES (?, ?, ?);");

                $resultat = $query->execute(array($nom_ciutat,$codi_pais,$poblacio));

                if($resultat)
                {
                    echo '<div class="missatge"> Ciutat afegida correctament </div>';
                }
            }
        }

        $query = $pdo->prepare("SELECT * FROM country;");
        $query->execute();

    ?>

    <form action="afegir_ciutat.php" method="POST">

        <label>País:</label>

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

        <br><br>

        <label>Nom de la ciutat:</label>
        <input type="text" name="nom_ciutat">

        <br><br>

        <label>Població:</label>
        <input type="number" name="poblacio">

        <br><br>

        <input type="submit" value="Afegir ciutat">

    </form>

    <br>

    <a href="index.php">Tornar a l'inici</a>

</body>
</html>
