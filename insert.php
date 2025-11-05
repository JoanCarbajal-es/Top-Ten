<?php
require_once "conexMarcador.php";

$coc = new conexMarcador();
$pd = $coc->getConexion();

if (isset($_POST["insert"])) {
    $nick = strtoupper(trim($_POST["nick"]));
    $punt = (int)($_POST["puntuacion"]);

    try {
        if($punt != 0){
            //! INSERTO LOS DATOS CON POS TEMPORAL ALTO
            $maxPos = $pd->query("SELECT MAX(pos) FROM topten")->fetchColumn();
            $newPos = $maxPos + 1;  
            $insert = $pd->prepare("INSERT INTO topten (pos, nick, score) VALUES (?, ?, ?)");
            $insert->execute([$newPos, $nick, $punt]);

            // Libero los pos a valores temporales altos para no tener nada del 1 al 10
            $pd->exec("UPDATE topten SET pos = pos + 100");  

            //! ACTUALIZO POS SEGUN EL NICK Y SCORE INTRODUCIDOS 
            // Obtengo pos temporales ordenados
            $stmt = $pd->query("SELECT pos FROM topten ORDER BY score DESC");
            $newPos = 1;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $update = $pd->prepare("UPDATE topten SET pos = ? WHERE pos = ?");
                $update->execute([$newPos, $row['pos']]);
                $newPos++;
            }

            //! ELIMINO SI HAY MÁS DE 10 POS
            $pd->exec("DELETE FROM topten WHERE pos > 10");

            echo "<p> Insertando nuevo nick y puntuacion........... </p>";
            echo "<p> Se ha insertado correctamente. </p>";
        }
        else{
            echo "<p> Has introducido una puntuacion 0 </p>";
            echo "<p> NO ha variado el marcador </p>";
        }
        
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" action="POST">
            <label for="nick">Nick (3 letras):</label>
                <input type="text" name="nick" maxlength="3">
            <br><br>

            <label for="puntuacion">Puntuación:</label>
                <input type="number" name="puntuacion" min="0">
            <br><br>
            
            <button type="submit" name="insert">Guardar</button>
        </form>
        <br>
        <a href="puntuaciones.php">Volver al tabla de puntuaciones</a>
    </div>
</body>
</html>