<?php

require_once '../clases/persona.php';


// ==========================================
// 1. CREAR LAS 3 PERSONAS
// ==========================================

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


// ==========================================
// 2. MODIFICAR INFORMACIÓN CON SETTERS
// ==========================================

$persona1->setNombre("Mariana");
$persona1->setApellidos("Martinez");

$persona2->setCorreo("kevinm@email.com");

$persona3->setEdad(28);


// ==========================================
// 3. PRUEBAS DE INFORMACIÓN INCORRECTA
// ==========================================

// Descomenta estas líneas cuando quieras hacer las pruebas.

// $persona1->setEdad(-5);
// $persona2->setEdad(200);
// $persona3->setNombre("");
// $persona1->setCorreo("correo-sin-formato");
// $persona2->setApellidos("Molina123");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Clase Persona</title>
</head>

<body>

    <h1>Listado de las 3 Personas</h1>



    <h3>Datos de Persona 1</h3>

    <p>
        <strong>Nombre:</strong>
        <?= $persona1->getNombre(); ?>
    </p>

    <p>
        <strong>Apellidos:</strong>
        <?= $persona1->getApellidos(); ?>
    </p>

    <p>
        <strong>Edad:</strong>
        <?= $persona1->getEdad(); ?>
    </p>

    <p>
        <strong>Correo:</strong>
        <?= $persona1->getCorreo(); ?>
    </p>

    <p>
        <strong>Mensaje:</strong>
        <?= $persona1->saludar(); ?>
    </p>


    <hr>


    <h3>Datos de Persona 2</h3>

    <p>
        <strong>Nombre:</strong>
        <?= $persona2->getNombre(); ?>
    </p>

    <p>
        <strong>Apellidos:</strong>
        <?= $persona2->getApellidos(); ?>
    </p>

    <p>
        <strong>Edad:</strong>
        <?= $persona2->getEdad(); ?>
    </p>

    <p>
        <strong>Correo:</strong>
        <?= $persona2->getCorreo(); ?>
    </p>

    <p>
        <strong>Mensaje:</strong>
        <?= $persona2->saludar(); ?>
    </p>


    <hr>



    <h3>Datos de Persona 3</h3>

    <p>
        <strong>Nombre:</strong>
        <?= $persona3->getNombre(); ?>
    </p>

    <p>
        <strong>Apellidos:</strong>
        <?= $persona3->getApellidos(); ?>
    </p>

    <p>
        <strong>Edad:</strong>
        <?= $persona3->getEdad(); ?>
    </p>

    <p>
        <strong>Correo:</strong>
        <?= $persona3->getCorreo(); ?>
    </p>

    <p>
        <strong>Mensaje:</strong>
        <?= $persona3->saludar(); ?>
    </p>


    <hr>


    <h3>Pruebas de información incorrecta</h3>

    <p>
        <strong>Edad Persona 1:</strong>
        <?= $persona1->getEdad(); ?>
    </p>

    <p>
        <strong>Correo Persona 1:</strong>
        <?= $persona1->getCorreo(); ?>
    </p>

    <p>
        <strong>Edad Persona 2:</strong>
        <?= $persona2->getEdad(); ?>
    </p>

    <p>
        <strong>Apellidos Persona 2:</strong>
        <?= $persona2->getApellidos(); ?>
    </p>

    <p>
        <strong>Nombre Persona 3:</strong>
        <?= $persona3->getNombre(); ?>
    </p>

</body>

</html>