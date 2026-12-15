<?php

/**
 * Clase Persona para gestionar la información básica de identidad 
 * (similar a los datos de un documento de identidad).
 */
class Persona
{
    // Declaración de las propiedades (atributos) de la clase
    public $nombre;
    public $apellidos;
    public $edad;
    public $genero;
    public $DNI;
    public $Nacionalidad;
    public $Nacimiento;
    public $Emision;
    public $Validez;
    public $NumSoporte;

    /**
     * Constructor para inicializar una nueva instancia de la clase Persona
     * con todos sus datos obligatorios.
     */
    public function __construct($nombre, $apellidos, $edad, $genero, $DNI, $Nacionalidad, $Nacimiento, $Emision, $Validez, $NumSoporte)
    {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->edad = $edad;
        $this->genero = $genero;
        $this->DNI = $DNI;
        $this->Nacionalidad = $Nacionalidad;
        $this->Nacimiento = $Nacimiento;
        $this->Emision = $Emision;
        $this->Validez = $Validez;
        $this->NumSoporte = $NumSoporte;
    }

    // --- MÉTODOS GETTERS (Para obtener el valor de las propiedades) ---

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

    public function getGenero()
    {
        return $this->genero;
    }

    public function getDNI()
    {
        return $this->DNI;
    }

    public function getNacionalidad()
    {
        return $this->Nacionalidad;
    }

    public function getNaciomiento()
    {
        return $this->Nacimiento;
    }

    public function getEmision()
    {
        return $this->Emision;
    }

    public function getValidez()
    {
        return $this->Validez;
    }

    public function getNumSoporte()
    {
        return $this->NumSoporte;
    }

    // --- MÉTODOS SETTERS (Para modificar el valor de las propiedades) ---

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function setApellidos($apellidos)
    {
        $this->apellidos = $apellidos;
    }

    public function setEdad($edad)
    {
        $this->edad = $edad;
    }

    public function setGenero($genero)
    {
        $this->genero = $genero;
    }

    public function setDNI($DNI)
    {
        $this->DNI = $DNI;
    }

    public function setNacionalidad($Nacionalidad)
    {
        $this->Nacionalidad = $Nacionalidad;
    }

    public function setNacimiento($Nacimiento)
    {
        $this->Nacimiento = $Nacimiento;
    }

    public function setEmision($Emision)
    {
        $this->Emision = $Emision;
    }

    public function setValidez($Validez)
    {
        $this->Validez = $Validez;
    }

    public function setNumSoporte($NumSoporte)
    {
        $this->NumSoporte = $NumSoporte;
    }

    /**
     * Destructor de la clase. Se ejecuta automáticamente cuando 
     * el objeto deja de ser utilizado o el script finaliza.
     */
    public function __destruct() {}
}

// Nota aclaratoria sobre el uso:
// Está hecho de las dos formas porque al inicializar mediante el constructor ya se asignan los valores, 
// y las llamadas posteriores con 'set' permiten actualizar o sobreescribir dichos valores si es necesario.

// 1. Creación del objeto 'persona' pasando los datos directamente al constructor
$persona = new Persona("Carmen", "ESPAÑOLA ESPAÑOLA", "46", "F", "99999999R", "ESP", "01-01-1980", "02-06-2021", "02-06-2031", "CAA000000");

// 2. Modificación o reasignación de los valores utilizando los métodos setters
$persona->setNombre("Carmen");
$persona->setApellidos("ESPAÑOLA ESPAÑOLA");
$persona->setEdad("46");
$persona->setGenero("F");
$persona->setDNI("99999999R");
$persona->setNacionalidad("ESP");
$persona->setNacimiento("01-01-1980");
$persona->setEmision("02-06-2021");
$persona->setValidez("02-06-2031");
$persona->setNumSoporte("CAA000000");

//Creación de la clase estudiante
class Estudiante extends Persona
{
    public $modulo;
    public function __construct($nombre, $apellidos, $edad, $genero, $DNI, $Nacionalidad, $Nacimiento, $Emision, $Validez, $NumSoporte, $modulo)
    {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->edad = $edad;
        $this->genero = $genero;
        $this->DNI = $DNI;
        $this->Nacionalidad = $Nacionalidad;
        $this->Nacimiento = $Nacimiento;
        $this->Emision = $Emision;
        $this->Validez = $Validez;
        $this->NumSoporte = $NumSoporte;
        $this->modulo = $modulo;
    }
    public function getModulo()
    {
        return $this->modulo;
    }
    
    public function setModulo($modulo){
        $this->modulo = $modulo;
    }
    public function __destruct()
    {}
}
// 1. Creación del objeto 'persona' pasando los datos directamente al constructor
$estudiante = new Estudiante("Carmen", "ESPAÑOLA ESPAÑOLA", "46", "F", "99999999R", "ESP", "01-01-1980", "02-06-2021", "02-06-2031", "CAA000000","DAW");

// 2. Modificación o reasignación de los valores utilizando los métodos setters
$estudiante->setNombre("Carmen");
$estudiante->setApellidos("ESPAÑOLA ESPAÑOLA");
$estudiante->setEdad("46");
$estudiante->setGenero("F");
$estudiante->setDNI("99999999R");
$estudiante->setNacionalidad("ESP");
$estudiante->setNacimiento("01-01-1980");
$estudiante->setEmision("02-06-2021");
$estudiante->setValidez("02-06-2031");
$estudiante->setNumSoporte("CAA000000");
$estudiante->setModulo("DAW");

class Docente extends Persona
{
    public $modulo;
    public function __construct($nombre, $apellidos, $edad, $genero, $DNI, $Nacionalidad, $Nacimiento, $Emision, $Validez, $NumSoporte, $modulo)
    {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->edad = $edad;
        $this->genero = $genero;
        $this->DNI = $DNI;
        $this->Nacionalidad = $Nacionalidad;
        $this->Nacimiento = $Nacimiento;
        $this->Emision = $Emision;
        $this->Validez = $Validez;
        $this->NumSoporte = $NumSoporte;
        $this->modulo = $modulo;
    }
    public function getModulo()
    {
        return $this->modulo;
    }
    
    public function setModulo($modulo){
        $this->modulo = $modulo;
    }
    public function __destruct()
    {}
}
// 1. Creación del objeto 'persona' pasando los datos directamente al constructor
$docente = new Docente("Carmen", "ESPAÑOLA ESPAÑOLA", "46", "F", "99999999R", "ESP", "01-01-1980", "02-06-2021", "02-06-2031", "CAA000000","DAW");

// 2. Modificación o reasignación de los valores utilizando los métodos setters
$docente->setNombre("Carmen");
$docente->setApellidos("ESPAÑOLA ESPAÑOLA");
$docente->setEdad("46");
$docente->setGenero("F");
$docente->setDNI("99999999R");
$docente->setNacionalidad("ESP");
$docente->setNacimiento("01-01-1980");
$docente->setEmision("02-06-2021");
$docente->setValidez("02-06-2031");
$docente->setNumSoporte("CAA000000");
$docente->setModulo("DAW");
?>