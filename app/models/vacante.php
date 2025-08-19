<?php

///    ./../cake/console/cake bake view all
class Vacante extends AppModel {
	var $name = 'Vacante';
	var $useTable = "vacantes";

	var $belongsTo = array(
		'Organo' => array(
			'className' => 'Organo',
			'foreignKey' => 'organo_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Area' => array(
			'className' => 'Area',
			'foreignKey' => 'area_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Registro' => array(
			'className' => 'Registro',
			'foreignKey' => 'saliente_id',
			'conditions' => '',
			'fields' => 'Registro.id,Registro.nombres,Registro.apellido_paterno,Registro.apellido_materno',
			'order' => ''
		),
		'Entrante' => array(

			'className' => 'Registro',
			'foreignKey' => 'ingresante_id',
			'conditions' => '',
			'fields' => 'Entrante.id,Entrante.nombres,Entrante.apellido_paterno,Entrante.apellido_materno',
			'order' => ''
		)
	);


}
?>
