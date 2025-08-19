<?php

///    ./../cake/console/cake bake view all
class Historial extends AppModel {

	var $name = 'Historial';
	var $useTable = "historial";
	 var $virtualFields = array(  
	   'fullname' => "CONCAT(Historial.apellido_paterno,' ',Historial.apellido_materno,', ',Historial.nombres)"  
	 );  
	 var $displayField = 'fullname'; 
	var $order = "Historial.created DESC";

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
		/*'Registro' => array(
			'className' => 'Registro',
			'foreignKey' => 'autor_id',
			'conditions' => 'Autor.id',
			'fields' => '',
			'order' => ''
		),*/
		'Autor' => array(
			'className' => 'Registro',
			'foreignKey' => 'autor_id',
			'conditions' => '',
			'fields' => 'Autor.id,Autor.nombres,Autor.apellido_materno,Autor.apellido_paterno',
			'order' => ''
		),
		'Cargo' => array(
			'className' => 'Cargo',
			'foreignKey' => 'cargo_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Profesion' => array(
			'className' => 'Profesion',
			'foreignKey' => 'profesion_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),		
		'Condicion' => array(
			'className' => 'Condicion',
			'foreignKey' => 'condicion_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),	
		'GrupoOcupacional' => array(
			'className' => 'GrupoOcupacional',
			'foreignKey' => 'grupo_ocupacional_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),	
		'NivelOcupacional' => array(
			'className' => 'NivelOcupacional',
			'foreignKey' => 'nivel_ocupacional_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Ubigeo' => array(
			'className' => 'Ubigeo',
			'foreignKey' => 'ubigeo_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),	
		'TipoPersonal' => array(
			'className' => 'TipoPersonal',
			'foreignKey' => 'tipo_personal_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),		
		'EstadoCivil' => array(
			'className' => 'EstadoCivil',
			'foreignKey' => 'estado_civil_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		));


	function read($kk = null,$id){
		$data = parent::read($kk,$id);
		App::import("Model","Ubigeo");
		$u = new Ubigeo();
		$details = $u->distrito($data["Historial"]["ubigeo_id"]);

		//var_dump($details);

		$data["Historial"]["UbiData"] = $details;

		$data["Historial"]["list1"] = $details["dpto"]["id"];
		$data["Historial"]["list2"] = $details["prov"]["id"];
		$data["Historial"]["list3"] =  $data["Historial"]["ubigeo_id"];
		return $data;
	}

}
?>
