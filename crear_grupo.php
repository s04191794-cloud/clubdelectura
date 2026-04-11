<?php include("db.php"); ?>

<form method="POST">
    Nombre: <input type="text" name="nombre"><br>
    Día: <input type="text" name="dia"><br>
    Hora: <input type="text" name="hora"><br>
    Libro: <input type="text" name="libro"><br>
    <button type="submit">Guardar</button>
</form>

<?php
if($_POST){
    $nombre = $_POST['nombre'];
    $dia = $_POST['dia'];
    $hora = $_POST['hora'];
    $libro = $_POST['libro'];

    $conn->query("INSERT INTO grupos(nombre,dia,hora,libro)
    VALUES('$nombre','$dia','$hora','$libro')");

    header("Location: index.php");
}
?>