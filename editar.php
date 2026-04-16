<?php 
    include 'Crud.php';
    $id = $_GET['id'];
    $crud = new CRUD();
    $info = $crud->actualizacion($id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizacion</title>
</head>
<body>
    <form action="actualizar.php" method="POST">
    <input type="text" hidden="" name="id" value="<?php echo $info['id']; ?> ">
    <input type="text" placeholder="Ingresa tu nombre" name="nombre" value="<?php echo $info['nombre']; ?> ">
    <button type="submit">Actualizar</button>
    </form>
</body>
</html>