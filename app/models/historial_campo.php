<?php
class HistorialCampo extends AppModel {

	var $name = 'HistorialCampo';
	var $useTable = "historial_campos";
	var $order = "HistorialCampo.created DESC";

	var $belongsTo = array(
		'Registro' => array(
			'className' => 'Registro',
			'foreignKey' => 'registro_id',
			'conditions' => '',
			'fields' =>  'Registro.id,Registro.dni,Registro.nombres,Registro.apellido_materno,Registro.apellido_paterno',
			'order' => ''
		),
		'Autor' => array(
			'className' => 'Login',
			'foreignKey' => 'autor_id',
			'conditions' => '',
			'fields' => 'Autor.id,Autor.nombres',
			'order' => ''
		)
	);
}
?>
