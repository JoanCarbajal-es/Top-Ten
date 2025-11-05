# 📋 Proyecto: Marcador de puntuaciones
# 🧑‍💻 Joan Carbajal Quispe

En el proyecto crearé una web que presentara un tablero con las 10 mejores puntuaciones de un juego, teniendo en cuenta una base de datos de **MySQL**.

---

## 🗂️ Estructura del proyecto

```
Proyecto
├── docker-compose.yml
├── mysql-init/
│   └── init.sql
├── web/
│   ├── Dockerfile
│   ├── 000-default.conf
│   └── src/
│       └── TopTen/
|           ├── marcador_v2.sql
|           ├── conexMarcador.php
|           ├── puntuaciones.php
|           ├── insert.php
│           └── README.md

```

---

## 🗄️ Base de datos (db)

### 📄 marcador_v2.sql
Este es el script de la db otorgada para realizar el proyecto.
Tiene el nombre de la db **marcador**, la tabla **topten** y sus inserts.

```sql
DROP DATABASE IF EXISTS marcador;
CREATE DATABASE IF NOT EXISTS marcador;
USE marcador;

CREATE TABLE topten (
    pos int primary key,
    nick varchar(3),						
    score  int
);
```

## Scripts .php

### conexMarcador.php
En este script se hará la conexión a la db que esta en un host **mysql** desde una clase **conexMarcador**.
Esta clase tendra atributos **$usuario**, **$clave**, **$bbdd** y **$conexion**.
Este último es con el que conectaré la db en la función `__construct()`.
Además haré una función `x  getConexion()` para devolver la conexión a la db.

```php
    public function __construct() {
        try {
            $this->conexion = new PDO('mysql:host=mysql;port=3306;dbname=' . $this->bbdd, $this->usuario, $this->clave);
            $this->conexion -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // echo "<p> Se ha conectado a la base de datos <p>";
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    function getConexion(){
        return $this->conexion;
    }
```

### puntuaciones.php
En este script crearé una **table** del marcador donde se verá la **posición**, la **puntuación** y el **nick**.
Además tendrá un **button** que te dirigirá a `insert.php`.

Se hará un **query** de todos los datos de la tabla.
Usando un `foreach()` imprimiré una fila de **pos**, **score** y **nick** por cada **query** que haga.

```php
    $query = "SELECT pos,nick,score FROM topten";
    $stmt = $pdo->prepare($query);
    $stmt->execute();

    echo "<table>";
    echo "<tr> <th>POSICIÓN</th> <th>PUNTUACIÓN</th> <th>NICK</th> </tr>";
    foreach ($stmt as $fila) {
        echo "<tr>";
        echo "<td>" . $fila['pos'] . "</td>";
        echo "<td>" . $fila['score'] . "</td>";
        echo "<td>" . $fila['nick']. "</td>";

        echo "</tr>";
    }
    echo "</table>";
```

---