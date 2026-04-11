<?php include("db.php");

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM grupos WHERE id=$id")->fetch_assoc();
?>

<form method="POST">
    Nombre: <input type="text" name="nombre" value="<?= $data['nombre'] ?>"><br>
    Día: <input type="text" name="dia" value="<?= $data['dia'] ?>"><br>
    Hora: <input type="text" name="hora" value="<?= $data['hora'] ?>"><br>
    Libro: <input type="text" name="libro" value="<?= $data['libro'] ?>"><br>
    <button type="submit">Actualizar</button>
</form>

<?php
if($_POST){
    $conn->query("UPDATE grupos SET 
    nombre='{$_POST['nombre']}',
    dia='{$_POST['dia']}',
    hora='{$_POST['hora']}',
    libro='{$_POST['libro']}'
    WHERE id=$id");

    header("Location: index.php");
}
?>