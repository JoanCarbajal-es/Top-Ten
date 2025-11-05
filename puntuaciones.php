<?php
    require_once "conexMarcador.php";
    
    if (isset($_POST["insert"])) {
        header("Location: insert.php");
        exit;
    }

    $conci = new conexMarcador();
    $pdo = $conci->getConexion();


    try {
        $query = "SELECT pos,nick,score FROM topten";

        $stmt = $pdo->prepare($query);
        $stmt->execute();

        echo "<h2> TABLA PUNTUACIONES </h2>";
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse; text-align: center;'>";
        echo "<tr style='background-color: #adadadff; color: white;'>";
        echo "<th>POSICIÓN</th> <th>PUNTUACIÓN</th> <th>NICK</th>";
        echo "</tr>";
        foreach ($stmt as $fila) {
            echo "<tr>";
            echo "<td>" . $fila['pos'] . "</td>";
            echo "<td>" . $fila['score'] . "</td>";
            echo "<td>" . $fila['nick']. "</td>";

            echo "</tr>";
        }
        echo "</table>";
        echo "<br>";

    } catch (PDOException $e) {
        echo "Error en la consulta: " . $e->getMessage();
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
            <div>
                <button name="insert">Insertar datos</button>
            </div>
        </form>
    </div>
</body>
</html>