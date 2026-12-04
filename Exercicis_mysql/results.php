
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

        $conn = mysqli_connect('localhost','ibtissam','ibtissam123');

        mysqli_select_db($conn, 'world');

        $codi_pais = $_GET["codi_pais"];

        $consulta = "SELECT city.Name as ciutat, country.Name as pais
                    FROM city
                    JOIN country ON city.CountryCode = country.Code
                    WHERE city.CountryCode = '$codi_pais';";

        $resultat = mysqli_query($conn, $consulta);

        if (!$resultat) {
                $message  = 'Consulta invàlida: ' . mysqli_error($conn) . "\n";
                $message .= 'Consulta realitzada: ' . $consulta;
                die($message);
        }
    ?>

    <h1>Ciutats del país seleccionat</h1>

    <table>

        <thead>
            <td colspan="4" align="center" bgcolor="cyan">
                Llistat de ciutats
            </td>
        </thead>

        <?php

            while($registre = mysqli_fetch_assoc($resultat))
            {
                echo "\t<tr>\n";

                echo "\t\t<td>".$registre["pais"]."</td>\n";
                echo "\t\t<td>".$registre["ciutat"]."</td>\n";
                echo "\t</tr>\n";
            }

        ?>

    </table>

</body>
</html>
