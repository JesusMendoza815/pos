<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi tienda</title>
</head>
<body>
  <h3>Buscar producto</h3>
  <p>Localiza de forma rápida tus productos</p>
  <form action="buscar.php" method="GET">
    <label>Buscar</label>
    <input type="text" placeholder="Producto a buscar" name="campo_buscar">
    <input type="submit" value="buscar">
  </form>

  <hr>

  <h2>Iniciar sesión</h2>
  <br>
  <form action="login.php" method="post">
    <div>
      <label for="user">Usuario:</label>
      <input type="text" name="user">
    </div>
    <br>
    <div>
      <label for="password">Contraseña:</label>
      <input type="password" name="password" required>
    </div>
    <br>
    <input type="submit" value="Iniciar sesion" required>
  </form>
</body>
</html>