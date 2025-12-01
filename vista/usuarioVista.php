<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <div class="container">

        <h1 class="text-center">Listado de Usuarios</h1>
        <table class="table table-primary table-striped table-hover">

            <thead class="table-dark">
                <tr>
                    <td>Id</td>
                    <td>Nombre</td>
                    <td>Usuario</td>
                    <td>Contraseña</td>
                </tr>
            </thead>
            <tbody>
                <?php foreach($usuarios as $usuario) { ?> 
                    <tr>
                        <td><?php echo $usuario["Id"]; ?></td>
                        <td><?php echo $usuario["nombre"]; ?></td>
                        <td><?php echo $usuario["username"]; ?></td>
                        <td><?php echo $usuario["password"]; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
</body>
</html>