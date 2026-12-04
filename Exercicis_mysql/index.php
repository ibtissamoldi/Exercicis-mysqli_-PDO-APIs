<html>
 <head>
 	<title>Filtre de ciutats per país</title>
 </head>
 
 <body>
 	<h1>Filtre de ciutats per país</h1>
 	
 	
 	<?php
 		$conn = mysqli_connect('localhost','ibtissam','ibtissam123');
 
 		mysqli_select_db($conn, 'world');
 
 		$consulta = "SELECT * FROM country;";
 
 		$resultat = mysqli_query($conn, $consulta);
 
 		if (!$resultat) {
     			$message  = 'Consulta invàlida: ' . mysqli_error($conn) . "\n";
     			$message .= 'Consulta realitzada: ' . $consulta;
     			die($message);
 		}
 	?>

    <form action="results.php" method="GET">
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

        <input type="submit" value="Filtrar">
    </form>
 	
 </body>
</html>