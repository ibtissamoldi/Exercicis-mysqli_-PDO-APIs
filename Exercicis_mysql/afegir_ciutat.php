
<!DOCTYPE html>
<html>
<head>
    <title>Afegir ciutat</title>
</head>

<body>

    <h1>Afegir ciutat</h1>

    <?php 

     $conn = mysqli_connect('localhost','ibtissam','ibtissam123');

        mysqli_select_db($conn, 'world');

        $consulta = "SELECT * FROM country;";
        $resultat = mysqli_query($conn, $consulta);
    ?>

    <form action="afegir_ciutat.php" method="POST">
        <label>País:</label>

        <select name="codi_pais">
            <?php
                while($registre = mysqli_fetch_assoc($resultat))
                {
                    echo "<option value='".$registre["Code"]."'>";
                    echo $registre["Name"];
                    echo "</option>";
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

    <?php

        if(isset($_POST["nom_ciutat"]))
        {
            $codi_pais = $_POST["codi_pais"];
            $nom_ciutat = $_POST["nom_ciutat"];
            $poblacio = $_POST["poblacio"];

            $consulta = "SELECT * FROM city
                         WHERE Name = '$nom_ciutat'
                         AND CountryCode = '$codi_pais';";

            $resultat = mysqli_query($conn, $consulta);

            $fila = mysqli_fetch_assoc($resultat);

            if ($fila) {
                echo '<div class="missatge"> Aquesta ciutat ja existeix en aquest país </div>';
            }
            else
            {

                $consulta = "INSERT INTO city(Name, CountryCode, Population)
                            VALUES ('$nom_ciutat', '$codi_pais', '$poblacio');";

                $resultat = mysqli_query($conn, $consulta);

                if($resultat)
                {
                    echo '<div class="missatge"> Ciutat afegida correctament </div>';
                }
            }
        }

    ?>

    <br>

    <a href="index.php">Tornar a l'inici</a>

</body>
</html>
