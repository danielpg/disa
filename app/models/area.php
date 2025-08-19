<?php
class Area extends AppModel {

	var $name = 'Area';
	var $useTable = 'areas';
	var $displayField = 'nombre';

	var $order = "Area.nombre ASC";

	//The Associations below have been created with all possible keys, those that are not needed can be removed
	var $belongsTo = array(
		'Organo' => array(
			'className' => 'Organo',
			'foreignKey' => 'organo_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);
	
}
?>
