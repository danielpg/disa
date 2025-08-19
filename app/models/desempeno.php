<?php
class Desempeno extends AppModel {

	var $name = 'Desempeno';
	var $useTable = 'desempenos';

	var $order = "Desempeno.periodo DESC";


	var $belongsTo = array(
		'Registro' => array(
			'className' => 'Registro',
			'foreignKey' => 'registro_id',
			'conditions' => '',
			'fields' => 'Registro.id,Registro.nombres,Registro.apellido_paterno,Registro.apellido_materno',
			'order' => ''
		)
	);



}
?>
