<?php
class Mov extends AppModel {
	
	var $name = 'Mov';
	var $useTable = 'movs';
	var $order = "Mov.fecha_inicio DESC";


	public $actsAs =
	 array('FileModel'=>
		    array(
		        'dir'=>array('uploads'),
		        'file_field'=>array('file'),
		        'file_db_file'=>array('archivo')
		        )
		  );
/*
- Permuta 
- Destaque
- reasignación
*/
	var $belongsTo = array(
		'Registro' => array(
			'className' => 'Registro',
			'foreignKey' => 'registro_id',
			'conditions' => "",
			'fields' => 'Registro.id,Registro.nombres,Registro.apellido_materno,Registro.apellido_paterno',
			'order' => ''
		),
		'Condicion' => array(
			'className' => 'Condicion',
			'foreignKey' => 'condicion_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),	
		'OrigenCondicion' => array(
			'className' => 'Condicion',
			'foreignKey' => 'origen_condicion_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

/*
	function beforeSave(){
		$this->data["Movimiento"]["autor_id"] = Credentials::get("__credentials.Login.registro_id");
		return parent::beforeSave();
	}*/


}

?>
