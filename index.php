<?php

include 'persona.php';

// Crear objetos
$persona1 = new Persona("Mariana", "Martinez", 18, "Marianam@email.com");
$persona2 = new Persona("Kevin", "Molina", 25, "Kevinm@email.com");
$persona3 = new Persona("Amparo", "Chaparro", 28, "Amparochapa@email.com");

// Modificar información correctamente
$persona1->setNombre("Mariana");
$persona1->setApellidos("Martinez");

$persona2->setCorreo("Kevinm@email.com");

$persona3->setEdad(28);

// Intentos de datos incorrectos
//  $persona1->setEdad(-5);
//   $persona2->setEdad(200);
//  $persona3->setNombre("");
//  $persona1->setCorreo("correo-sin-formato");
//  $persona2->setApellidos("Molina123");


// echo $persona1->nombre;

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Clase Persona</title>
</head>
<body>

    <p style="color:blue;"><strong>Prueba con echo de getNombre():</strong> 
        <?php echo $persona1->getNombre(); ?>
    </p>

<h1>Listado de las 3 Personas</h1>

<h3>Datos Persona 1</h3>
<p><strong>Nombre:</strong> <?= $persona1->getNombre(); ?></p>
<p><strong>Apellidos:</strong> <?= $persona1->getApellidos(); ?></p>
<p><strong>Edad:</strong> <?= $persona1->getEdad(); ?></p>
<p><strong>Correo:</strong> <?= $persona1->getCorreo(); ?></p>
<p><strong>Mensaje:</strong> <?= $persona1->saludar(); ?></p>

<hr>

<h3>Datos Persona 2</h3>
<p><strong>Nombre:</strong> <?= $persona2->getNombre(); ?></p>
<p><strong>Apellidos:</strong> <?= $persona2->getApellidos(); ?></p>
<p><strong>Edad:</strong> <?= $persona2->getEdad(); ?></p>
<p><strong>Correo:</strong> <?= $persona2->getCorreo(); ?></p>
<p><strong>Mensaje:</strong> <?= $persona2->saludar(); ?></p>

<hr>

<h3>Datos Persona 3</h3>
<p><strong>Nombre:</strong> <?= $persona3->getNombre(); ?></p>
<p><strong>Apellidos:</strong> <?= $persona3->getApellidos(); ?></p>
<p><strong>Edad:</strong> <?= $persona3->getEdad(); ?></p>
<p><strong>Correo:</strong> <?= $persona3->getCorreo(); ?></p>
<p><strong>Mensaje:</strong> <?= $persona3->saludar(); ?></p>

<hr>

<h3>Pruebas de información incorrecta</h3>

<p>Intento de edad negativa Persona 1: <?= $persona1->getEdad(); ?></p>
<p>Intento de correo inválido Persona 1: <?= $persona1->getCorreo(); ?></p>
<p>Intento de edad mayor a 120 Persona 2: <?= $persona2->getEdad(); ?></p>
<p>Intento de apellido inválido Persona 2: <?= $persona2->getApellidos(); ?></p> 
<p>Intento de nombre vacío Persona 3: <?= $persona3->getNombre(); ?></p>

</body>
</html>