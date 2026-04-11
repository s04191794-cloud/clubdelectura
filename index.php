<?php include("db.php"); ?>

<h1>Club de Lectura</h1>

<a href="crear_grupo.php">Crear Grupo</a> |
<a href="crear_persona.php">Agregar Persona</a>

<h2>Grupos</h2>

<?php
$result = $conn->query("SELECT * FROM grupos");

while($row = $result->fetch_assoc()){
    echo "<p>
    {$row['nombre']} - {$row['dia']} {$row['hora']} - Libro: {$row['libro']}
    <a href='editar_grupo.php?id={$row['id']}'>Editar</a>
    <a href='eliminar_grupo.php?id={$row['id']}'>Eliminar</a>
    </p>";
}
?>

<h2>Personas</h2>

<?php
$result = $conn->query("
SELECT personas.*, grupos.nombre AS grupo 
FROM personas 
LEFT JOIN grupos ON personas.grupo_id = grupos.id
");

while($row = $result->fetch_assoc()){
    echo "<p>
    {$row['nombre']} ({$row['edad']} años) - Grupo: {$row['grupo']}
    <a href='editar_persona.php?id={$row['id']}'>Editar</a>
    <a href='eliminar_persona.php?id={$row['id']}'>Eliminar</a>
    </p>";
}
?>