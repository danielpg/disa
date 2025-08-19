<?php
class Pension extends AppModel {

	var $name = 'Pension';
	var $useTable = "pensiones";
	var $displayField = 'nombre';
	var $order = "Pension.nombre ASC";
}
?>
