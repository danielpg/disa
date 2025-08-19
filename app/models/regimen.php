<?php
class Regimen extends AppModel {

	var $name = 'Regimen';
	var $useTable = "regimens";
	var $displayField = 'nombre';
	var $order = "Regimen.nombre ASC";
}
?>
