<?php

require_once 'modelo/empleado.php';
require_once 'modelo/empresa.php';

$e1 = new Empleado();
$e1-> Nombre = 'Jose';
$e1-> Apellido = 'Perez';
$e1-> Puesto = 'Arquitecto';

$e2 = new Empleado();
$e2-> Nombre = 'Juan';
$e2-> Apellido = 'Rodriguez';
$e2-> Puesto = 'Analista';

$e3 = new Empleado();
$e3-> Nombre = 'Analia';
$e3-> Apellido = 'Gomez';
$e3-> Puesto = 'Representante';

$e4 = new Empleado();
$e4-> Nombre = 'Juana';
$e4-> Apellido = 'Lopez';
$e4-> Puesto = 'Directora';

$e5 = new Empleado();
$e5-> Nombre = 'Antonio';
$e5-> Apellido = 'Adalberti';
$e5-> Puesto = 'RRHH';

$em = new Empresa();
$em->RazonSocial = 'La Empresa s.a.';
$em->Direccion = 'Callao 1221';
$em->Empleados[] = $e1;
$em->Empleados[] = $e2;
$em->Empleados[] = $e3;
$em->Empleados[] = $e4;
$em->Empleados[] = $e5;


$em-> MostrarEmpresa();