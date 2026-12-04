
<!DOCTYPE html>
<html>
<head>
    <title>Resultats</title>

    <style>
        table, td {
            border: 1px solid black;
            border-spacing: 0px;
        }
    </style>
</head>

<body>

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

        $codi_pais = $_GET["codi_pais"];

        $query = $pdo->prepare("SELECT city.Name AS ciutat,country.Name AS pais FROM city
                                JOIN country ON city.CountryCode = country.Code
                                WHERE city.CountryCode = ?;");
        $query->execute(array($codi_pais));
    ?>

    <h1>Ciutats del país seleccionat</h1>

    <table>

        <thead>
            <td colspan="2" align="center" bgcolor="cyan">
                Llistat de ciutats
            </td>
        </thead>

        <?php

            $row = $query->fetch();

            while ($row) {

                echo "\t<tr>\n";

                echo "\t\t<td>".$row["pais"]."</td>\n";
                echo "\t\t<td>".$row["ciutat"]."</td>\n";

                echo "\t</tr>\n";

                $row = $query->fetch();
            }


        ?>

    </table>

</body>
</html>
