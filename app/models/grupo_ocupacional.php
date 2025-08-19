<?php
class GrupoOcupacional extends AppModel {

	var $name = 'GrupoOcupacional';
	var $useTable = "grupo_ocupacional";
	var $displayField = 'nombre';

	var $actsAs = array('Tree');
}
?>
