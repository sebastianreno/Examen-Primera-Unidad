<?php
// -------------------- PROCESAR DATOS --------------------
$cedula = $_POST['cedula'];
$nombre = $_POST['nombre'];
$fecha = $_POST['fecha'];

// Guardar nombre, precio y cantidad de los productos
$productos = [
    [
        'nombre' => $_POST['nombre_producto1'],
        'precio' => $_POST['producto1'],
        'cantidad' => $_POST['cantidad1']
    ],
    [
        'nombre' => $_POST['nombre_producto2'],
        'precio' => $_POST['producto2'],
        'cantidad' => $_POST['cantidad2']
    ],
    [
        'nombre' => $_POST['nombre_producto3'],
        'precio' => $_POST['producto3'],
        'cantidad' => $_POST['cantidad3']
    ]
];

// Calcular total general
$total = 0;
foreach ($productos as $p) {
    $total += floatval($p['precio']) * intval($p['cantidad']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resumen de Compra</title>
  <style>
    body {
      background-color: #f4f6f8;
      font-family: "Poppins", sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 20px;
    }

    .resumen {
      background-color: #ffffff;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
      width: 90%;
      max-width: 750px;
      padding: 40px 35px;
      box-sizing: border-box;
    }

    h2 {
      text-align: center;
      color: #2196f3;
      font-size: 2em;
      margin-bottom: 30px;
    }

    .datos {
      margin-bottom: 25px;
      padding: 15px 20px;
      background-color: #f9fafc;
      border-radius: 10px;
      line-height: 1.8em;
    }

    .datos p {
      font-size: 1rem;
      margin: 5px 0;
      color: #333;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      margin-bottom: 25px;
      text-align: center;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 14px 10px;
      font-size: 1rem;
    }

    th {
      background-color: #2196f3;
      color: #fff;
      font-weight: 600;
    }

    tr:nth-child(even) {
      background-color: #f7f7f7;
    }

    .total-box {
      text-align: center;
      padding: 20px;
      background-color: #e8f4fd;
      border-radius: 10px;
      font-size: 1.3rem;
      color: #000;
      font-weight: bold;
      letter-spacing: 0.5px;
      margin-bottom: 20px;
    }

    .boton-volver {
      display: inline-block;
      background-color: #2196f3;
      color: white;
      padding: 12px 25px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: background 0.3s ease;
    }

    .boton-volver:hover {
      background-color: #1976d2;
    }

    .gracias {
      text-align: center;
      color: #4caf50;
      font-size: 1.1rem;
      font-weight: 600;
      margin-top: 15px;
    }

    @media (max-width: 600px) {
      .resumen {
        padding: 25px 20px;
      }
      th, td {
        font-size: 14px;
        padding: 10px;
      }
      .total-box {
        font-size: 1.1rem;
      }
    }
  </style>
</head>
<body>
  <div class="resumen">
    <h2>🧾 Resumen de la Compra</h2>

    <div class="datos">
      <p><strong>Cédula:</strong> <?= htmlspecialchars($cedula) ?></p>
      <p><strong>Nombre:</strong> <?= htmlspecialchars($nombre) ?></p>
      <p><strong>Fecha de compra:</strong> <?= htmlspecialchars($fecha) ?></p>
    </div>

    <table>
      <tr>
        <th>Producto</th>
        <th>Precio</th>
        <th>Cantidad</th>
        <th>Subtotal</th>
      </tr>
      <?php foreach ($productos as $p): ?>
        <?php if (!empty($p['nombre'])): ?>
          <tr>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td>$<?= number_format($p['precio'], 2) ?></td>
            <td><?= htmlspecialchars($p['cantidad']) ?></td>
            <td>$<?= number_format($p['precio'] * $p['cantidad'], 2) ?></td>
          </tr>
        <?php endif; ?>
      <?php endforeach; ?>
    </table>

    <div class="total-box">
      Total a pagar: $<?= number_format($total, 2) ?>
    </div>

    <div style="text-align: center;">
      <a href="index.html" class="boton-volver">Volver a la tienda</a>
    </div>

    <p class="gracias">¡Gracias por tu compra! </p>
  </div>
</body>
</html>