<?php

class Persona
{

    private $nombre;
    private $apellidos;
    private $edad;
    private $correo;


    public function __construct($nombre, $apellidos, $edad, $correo)
    {
        $this->setNombre($nombre);
        $this->setApellidos($apellidos);
        $this->setEdad($edad);
        $this->setCorreo($correo);
    }


    public function getNombre()
    {
        return $this->nombre;
    }

    public function getApellidos()
    {
        return $this->apellidos;
    }

    public function getEdad()
    {
        return $this->edad;
    }

    public function getCorreo()
    {
        return $this->correo;
    }


    public function setNombre($nombre)
    {
        if (is_string($nombre) && trim($nombre) !== "") {

            $this->nombre = trim($nombre);
            return true;

        }

        return false;
    }


    public function setApellidos($apellidos)
    {
        if (
            is_string($apellidos) &&
            trim($apellidos) !== "" &&
            preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $apellidos)
        ) {

            $this->apellidos = trim($apellidos);
            return true;

        }

        return false;
    }


    public function setEdad($edad)
    {
        if (is_numeric($edad) && $edad >= 0 && $edad <= 120) {

            $this->edad = $edad;
            return true;

        }

        return false;
    }


    public function setCorreo($correo)
    {
        if (filter_var($correo, FILTER_VALIDATE_EMAIL)) {

            $this->correo = $correo;
            return true;

        }

        return false;
    }

    public function saludar()
    {
        return "Hola, me llamo " .
            $this->nombre . " " .
            $this->apellidos .
            ", tengo " . $this->edad .
            " años y mi correo es " .
            $this->correo . ".";
    }
}

?>