<?php
require "conexion.php";

$nombre          = trim($_POST['nombre']);
$edad            = trim($_POST['edad']);
$fechaNacimiento = trim($_POST['cumple']);
$cantMascota     = trim($_POST['cuan']);
$especie         = trim($_POST['especie']);
$snackFavorito   = trim($_POST['snack']);
$mejorAmigo      = trim($_POST['friend']);
$hermanos        = trim($_POST['hermanos']);
$hermanas        = trim($_POST['hermanas']);
$ordNacimiento   = trim($_POST['orden']);
$nomFamilia      = trim($_POST['nomfam']);
$colorFav        = trim($_POST['color']);
$temaFav         = trim($_POST['tema']);
$lugarFav        = trim($_POST['lugar']);
$hobbies         = trim($_POST['hobbie']);
$cosBravo        = trim($_POST['bravo']);
$cosFeliz        = trim($_POST['feliz']);

$sql = "INSERT INTO formulario
    (nombre, edad, cumpleaños, cuantosanimal, nombreanimal, snack, mejoramigo,
     cuantoshermanos, cuantashermanas, orden_nacimiento, nombreshermanos,
     color, materia, lugar, aficiones, enoja, feliz)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($enlace, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "sssssssssssssssss",
    $nombre, $edad, $fechaNacimiento, $cantMascota, $especie, $snackFavorito,
    $mejorAmigo, $hermanos, $hermanas, $ordNacimiento, $nomFamilia,
    $colorFav, $temaFav, $lugarFav, $hobbies, $cosBravo, $cosFeliz
);

$exito = mysqli_stmt_execute($stmt);
$error = $exito ? "" : mysqli_error($enlace);

mysqli_stmt_close($stmt);
mysqli_close($enlace);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>All about me</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<style>
  th, td {
    border: 1px solid black;
    border-radius: 10px;
    background-color: Violet;
  }
</style>

<body>
<div class="container mt-4" style="max-width: 700px;">

    <?php if ($exito): ?>
        <div class="alert alert-success" role="alert">¡Datos guardados correctamente!</div>
    <?php else: ?>
        <div class="alert alert-danger" role="alert">Error al guardar: <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <table>
        <tr>
            <th rowspan="2"><img src="resources/img_ninas.jpg" alt="all about me" width="160" height="150"></th>
            <td><p>Name</p><br><p><?= htmlspecialchars($nombre) ?></p></td>
            <td><p>Age</p><br><p><?= htmlspecialchars($edad) ?></p></td>
        </tr>
        <tr>
            <td><p>Pets</p><br><p><?= htmlspecialchars($cantMascota . " " . $especie) ?></p></td>
            <td><p>Birthday</p><br><p><?= htmlspecialchars($fechaNacimiento) ?></p></td>
        </tr>
        <tr>
            <td rowspan="2"><p>Favorite snacks</p><br><p><?= htmlspecialchars($snackFavorito) ?></p></td>
            <td><p>Bestfriend</p><br><p><?= htmlspecialchars($mejorAmigo) ?></p></td>
            <td rowspan="2"><p>Family</p><br><p>
                Brothers: <?= htmlspecialchars($hermanos) ?><br>
                Sisters: <?= htmlspecialchars($hermanas) ?><br>
                Birth order: <?= htmlspecialchars($ordNacimiento) ?><br>
                <?= htmlspecialchars($nomFamilia) ?>
            </p></td>
        </tr>
        <tr>
            <td><p>Favorite toy/game</p><br><p><?= htmlspecialchars($temaFav) ?></p></td>
        </tr>
        <tr>
            <td colspan="2"><p>Favorite color</p><br><p><?= htmlspecialchars($colorFav) ?></p></td>
            <td rowspan="2"><p>Favorite subject</p><br><p><?= htmlspecialchars($temaFav) ?></p></td>
        </tr>
        <tr>
            <td colspan="2"><p>Favorite place</p><br><p><?= htmlspecialchars($lugarFav) ?></p></td>
        </tr>
        <tr>
            <td rowspan="2"><p>Hobbies</p><br><p><?= htmlspecialchars($hobbies) ?></p></td>
            <td rowspan="2" colspan="2"><p>What's angry me?</p><p><?= htmlspecialchars($cosBravo) ?></p><br>
            <p>What make me happy?</p><p><?= htmlspecialchars($cosFeliz) ?></p></td>
        </tr>
    </table>

    <a href="contacto.html" class="btn btn-primary">&larr; Volver al formulario</a>

</div>
</body>
</html>
