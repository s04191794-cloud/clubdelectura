<?php include("db.php");

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM personas WHERE id=$id")->fetch_assoc();
?>

<form method="POST">
    Nombre: <input type="text" name="nombre" value="<?= $data['nombre'] ?>"><br>
    Edad: <input type="number" name="edad" value="<?= $data['edad'] ?>"><br>

    Grupo:
    <select name="grupo_id">
        <?php
        $grupos = $conn->query("SELECT * FROM grupos");
        while($g = $grupos->fetch_assoc()){
            $selected = ($g['id'] == $data['grupo_id']) ? "selected" : "";
            echo "<option value='{$g['id']}' $selected>{$g['nombre']}</option>";
        }
        ?>
    </select><br>

    <button type="submit">Actualizar</button>
</form>

<?php
if($_POST){
    $conn->query("UPDATE personas SET 
    nombre='{$_POST['nombre']}',
    edad='{$_POST['edad']}',
    grupo_id='{$_POST['grupo_id']}'
    WHERE id=$id");

    header("Location: index.php");
}
?>