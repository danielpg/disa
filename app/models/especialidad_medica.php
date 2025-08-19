<?php
class EspecialidadMedica extends AppModel {

	var $name = 'EspecialidadMedica';
	var $useTable = "especialidad_medicas";
	var $displayField = 'nombre';

	var $order = "EspecialidadMedica.nombre ASC";
}
?>
