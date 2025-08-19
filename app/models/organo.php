<?php
class Organo extends AppModel {
	var $displayField = 'nombre';
	var $name = 'Organo';
	var $useTable = "organos";

	var $actsAs = array('Tree');
	
}
?>
