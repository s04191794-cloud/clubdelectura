<?php include("db.php"); ?>

<form method="POST">
    Nombre: <input type="text" name="nombre"><br>
    Edad: <input type="number" name="edad"><br>

    Grupo:
    <select name="grupo_id">
        <?php
        $grupos = $conn->query("SELECT * FROM grupos");
        while($g = $grupos->fetch_assoc()){
            echo "<option value='{$g['id']}'>{$g['nombre']}</option>";
        }
        ?>
    </select><br>

    <button type="submit">Guardar</button>
</form>

<?php
if($_POST){
    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $grupo = $_POST['grupo_id'];

    $conn->query("INSERT INTO personas(nombre,edad,grupo_id)
    VALUES('$nombre','$edad','$grupo')");

    header("Location: index.php");
}
?>