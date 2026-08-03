<?php

require_once '../models/persona.php';


$persona1 = new Persona(
    "Mariana",
    "Martinez",
    18,
    "marianam@email.com"
);

$persona2 = new Persona(
    "Kevin",
    "Molina",
    25,
    "kevinm@email.com"
);

$persona3 = new Persona(
    "Amparo",
    "Chaparro",
    28,
    "amparochapa@email.com"
);

$persona1->setNombre("Mariana");
$persona1->setApellidos("Martinez");
$persona1->setEdad(18);
$persona1->setCorreo("marianam@email.com");

$persona2->setNombre("Kevin");
$persona2->setApellidos("Molina");
$persona2->setEdad(25);
$persona2->setCorreo("kevinm@email.com");

$persona3->setNombre("Amparo");
$persona3->setApellidos("Chaparro");
$persona3->setEdad(28);
$persona3->setCorreo("amparochapa@email.com");

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Validaciones Persona</title>

</head>

<body>

    <h1>Listado de Personas</h1>

    <h2>Información correcta</h2>

    <h3>Persona 1</h3>

    <?php

    echo "<p><strong>Nombre:</strong> " . $persona1->getNombre() . "</p>";

    echo "<p><strong>Apellidos:</strong> " . $persona1->getApellidos() . "</p>";

    echo "<p><strong>Edad:</strong> " . $persona1->getEdad() . "</p>";

    echo "<p><strong>Correo:</strong> " . $persona1->getCorreo() . "</p>";

    echo "<p><strong>Mensaje:</strong> " . $persona1->saludar() . "</p>";

    ?>


    <hr>


    <h3>Persona 2</h3>

    <?php

    echo "<p><strong>Nombre:</strong> " . $persona2->getNombre() . "</p>";

    echo "<p><strong>Apellidos:</strong> " . $persona2->getApellidos() . "</p>";

    echo "<p><strong>Edad:</strong> " . $persona2->getEdad() . "</p>";

    echo "<p><strong>Correo:</strong> " . $persona2->getCorreo() . "</p>";

    echo "<p><strong>Mensaje:</strong> " . $persona2->saludar() . "</p>";

    ?>


    <hr>


    <h3>Persona 3</h3>

    <?php

    echo "<p><strong>Nombre:</strong> " . $persona3->getNombre() . "</p>";

    echo "<p><strong>Apellidos:</strong> " . $persona3->getApellidos() . "</p>";

    echo "<p><strong>Edad:</strong> " . $persona3->getEdad() . "</p>";

    echo "<p><strong>Correo:</strong> " . $persona3->getCorreo() . "</p>";

    echo "<p><strong>Mensaje:</strong> " . $persona3->saludar() . "</p>";

    ?>


    <hr>

    <h2>Pruebas de información incorrecta</h2>


    <?php

    echo "<h3>Prueba 1: Edad negativa</h3>";

    $resultado = $persona1->setEdad(-5);

    if ($resultado == false) {

        echo "<p> Edad -5 rechazada.</p>";

    }

    echo "<p>Edad actual: " . $persona1->getEdad() . "</p>";


    echo "<h3>Prueba 2: Edad mayor a 120</h3>";

    $resultado = $persona2->setEdad(200);

    if ($resultado == false) {

        echo "<p> Edad 200 rechazada.</p>";

    }

    echo "<p>Edad actual: " . $persona2->getEdad() . "</p>";


    echo "<h3>Prueba 3: Nombre vacío</h3>";

    $resultado = $persona3->setNombre("   ");

    if ($resultado == false) {

        echo "<p> Nombre vacío rechazado.</p>";

    }

    echo "<p>Nombre actual: " . $persona3->getNombre() . "</p>";


    echo "<h3>Prueba 4: Correo incorrecto</h3>";

    $resultado = $persona1->setCorreo("correo-sin-formato");

    if ($resultado == false) {

        echo "<p> Correo inválido rechazado.</p>";

    }

    echo "<p>Correo actual: " . $persona1->getCorreo() . "</p>";


    echo "<h3>Prueba 5: Apellidos con números</h3>";

    $resultado = $persona2->setApellidos("Molina123");

    if ($resultado == false) {

        echo "<p> Apellido con números rechazado.</p>";

    }

    echo "<p>Apellidos actuales: " . $persona2->getApellidos() . "</p>";

    ?>

</body>

</html>