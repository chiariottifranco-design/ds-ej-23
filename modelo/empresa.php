<?php

class Empresa{

public $RazonSocial;
public $Direccion;
public $Empleados = [];

public function MostrarEmpresa(){

echo 'Información de la Empresa: <br>';
echo 'Razon Social: ' . $this->RazonSocial . '<br>';
echo 'Dirección: ' . $this->Direccion . '<br>';

echo 'Empleados: <br>';

foreach ($this->Empleados as $e){
    echo $e->Apellido . ', ' . $e->Nombre . ' - ' . $e->Puesto . '<br>';
}

}

}