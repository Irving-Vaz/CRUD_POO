<?php 
    include 'Crud.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
</head>
<body>
    <form action="guardar.php" method="POST">
    <input type="text" placeholder="Ingresa tu nombre" name="nombre">
    <button type="submit">Guardar</button>
    </form>
    <table>
        <tr>
            <th>Id</th>
            <th>Nombre</th>
            <th>Editar</th>
            <th>Eliminar</th>
        </tr>
        <?php
            $crud = new CRUD();
            $datos = $crud->mostrar();
            foreach($datos as $dato):
                $id = $dato['id'];
        ?>
        <tr>
            <td><?php echo $id;?></td>
            <td><?php echo $dato['nombre']; ?></td>
            <td><a href="editar.php?id=<?php echo $id; ?>">Editar</a></td>
            <td><a href="eliminar.php?id=<?php echo $id;?>">Eliminar</a></td>
        </tr>
        <?php 
            endforeach;
        ?>
    </table>
</body>
</html>