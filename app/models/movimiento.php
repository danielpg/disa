<?php
class Movimiento extends AppModel {
	
	var $name = 'Movimiento';
	var $useTable = 'movimientos';
	var $order = "Movimiento.fecha_inicio DESC";


	public $actsAs =
	 array('FileModel'=>
		    array(
		        'dir'=>array('uploads'),
		        'file_field'=>array('file'),
		        'file_db_file'=>array('archivo')
		        )
		  );

	var $belongsTo = array(
		'Organo' => array(
			'className' => 'Organo',
			'foreignKey' => 'organo_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'OrganoInicial' => array(
			'className' => 'Organo',
			'foreignKey' => 'inicial_organo_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Cargo' => array(
			'className' => 'Cargo',
			'foreignKey' => 'cargo_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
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
		'CondicionFinal' => array(
			'className' => 'Condicion',
			'foreignKey' => 'final_condicion_id',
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
	
		'TipoMovimiento' => array(
			'className' => 'TipoMovimiento',
			'foreignKey' => 'tipo_movimiento_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);


	function beforeSave(){


		$checklist = array();
		if(isset($this->data["Movimiento"]["org5"]))$checklist[] = $this->data["Movimiento"]["org5"];
		if(isset($this->data["Movimiento"]["org4"]))$checklist[] = $this->data["Movimiento"]["org4"];
		if(isset($this->data["Movimiento"]["org3"]))$checklist[] = $this->data["Movimiento"]["org3"];
		if(isset($this->data["Movimiento"]["org2"]))$checklist[] = $this->data["Movimiento"]["org2"];
		if(isset($this->data["Movimiento"]["org1"]))$checklist[] = $this->data["Movimiento"]["org1"];

		foreach($checklist as $val){
			if(!empty($val)){
				$organo_id = $val;
				$this->data["Movimiento"]["organo_id"] = $organo_id;
				//ClassRegistry::getObject('controller')->_flash($organo_id);
				break;
			}
		}

		if(!$this->exists()){
			App::import("Model","Registro");
			$r = new Registro();
			$r->save_historial = false;
			$r->unbindModelAll();
			$dd = $r->find("first",array("conditions"=>array("Registro.id"=>$this->data["Movimiento"]["registro_id"])));
			$this->data["Movimiento"]["inicial_organo_id"] = $dd["Registro"]["organo_id"];
			$r->id = $dd["Registro"]["id"];
			if(!empty($this->data["Movimiento"]["organo_id"])){
				$r->saveField("organo_id",$this->data["Movimiento"]["organo_id"]);
			}


			if(in_array($this->data["Movimiento"]["tipo_desplazamiento_id"],array(5,6))){
				$r->saveField("tipo_personal_id",TP_CESE);			
				$r->saveField("cese_fecha",date("Y-m-d"));	
			} else {
				$r->saveField("tipo_personal_id",$this->data["Movimiento"]["tipo_personal_id"]);
				if($this->data["Movimiento"]["tipo_personal_id"]==TP_CESE)	{
					$r->saveField("cese_fecha",date("Y-m-d"));	
				}
			}

		}

		$this->data["Movimiento"]["autor_id"] = Credentials::get("__credentials.Login.registro_id");
		return parent::beforeSave();
	}


}

?>
