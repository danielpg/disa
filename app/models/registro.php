<?php

///    ./../cake/console/cake bake view all
class Registro extends AppModel {
	var $name = 'Registro';
	var $useTable = "registros";
	var $virtualFields = array(  
	   'fullname' => "CONCAT(Registro.dni,' ',Registro.apellido_paterno,' ',Registro.apellido_materno,', ',Registro.nombres)"  
	 );  
	//'name' => 'User.first_name || \' \' || User.last_name'
	var $displayField = 'fullname'; 
	var $order = "Registro.apellido_paterno ASC,Registro.apellido_materno ASC,Registro.nombres ASC";
	var $save_historial = true;

	public $actsAs =
	 array('FileModel'=>
		    array(
		        'dir'=>array('uploads',"uploads"),
		        'file_field'=>array('file',"archivo_nombra"),
		        'file_db_file'=>array('foto',"archivo_nombramiento")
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
		'Cargo' => array(
			'className' => 'Cargo',
			'foreignKey' => 'cargo_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Regimen' => array(
			'className' => 'Regimen',
			'foreignKey' => 'regimen_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Pension' => array(
			'className' => 'Pension',
			'foreignKey' => 'pension_id',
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
		'Ubigeo' => array(
			'className' => 'Ubigeo',
			'foreignKey' => 'ubigeo_id',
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
		'TipoPersonal' => array(
			'className' => 'TipoPersonal',
			'foreignKey' => 'tipo_personal_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),		
		'EspecialidadMedica' => array(
			'className' => 'EspecialidadMedica',
			'foreignKey' => 'especialidad_medica_id',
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

	var $hasMany = array(
		'Capacitacion' => array(
			'className' => 'Capacitacion',
			'foreignKey' => 'registro_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		),
		'Documento' => array(
			'className' => 'Documento',
			'foreignKey' => 'registro_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		)
	);

	var $validate = array(
        'nombres' => array(
			'allowEmpty' => false,
			'rule' => '/^[^1234567890!"#\[\]$%&¡\{\}*@¿_:;,.-\s$]/i',
			'message' => 'Valores invalidos.'
		),
        'dni' => array(
			array(
				'allowEmpty' => false,
				'rule'    => array('numeric'),
				'message' => 'Solo valores numericos.'
			),
			array(
				 'rule'    => array('between', 8, 8),
		    	'message' => 'DNI debe contener 8 digitos.'
			)
		),
     /*   'nro_ficha' => array(
			'allowEmpty' => false,
			'rule'    => array('numeric'),
			'message' => 'Solo valores numericos.'
		),*/
        'apellido_paterno' => array(
			'allowEmpty' => false,
			'rule' => '/^[^1234567890!"#\[\]$%&¡\{\}*@¿_:;,.-\s$]/i',
			'message' => 'Valores invalidos.'
		),
        'apellido_materno' => array(
			'allowEmpty' => false,
			'rule' => '/^[^1234567890!"#\[\]$%&¡\{\}*@¿_:;,.-\s$]/i',
			'message' => 'Valores invalidos.'
		),
        'email' => array(
			'allowEmpty' => true,
			'rule' => 'email',
			'message' => 'Correo electronico invalido.'
		),
        'list1' => array(
			'rule' =>array('validate_lists',"list1"),
			'allowEmpty' => false,
			'required' => true,
			'message' => 'Seleccionar opcion.'
		),
        'list2' => array(
			'rule' => array('validate_lists',"list2"),	'allowEmpty' => false,	
			'required' => true,
			'message' => 'Seleccionar opcion.'
		),
        'list3' => array(
			'rule' => array('validate_lists',"list3"),	'allowEmpty' => false,		
			'required' => true,
			'message' => 'Seleccionar opcion.'
		)
    );

//grep -i -n ‘This field cannot be left blank’ *

/*
'file' => array(
		    'file_notempty' =>array(
				'on'         => 'create',
				'rule'    => array('file_notempty',"file"),
				'message' => 'Adjuntar archivo.'
			),
            'file_checktype' =>array(
				'on'         => 'create',
                'rule' => array('file_checktype'),
                'message' => 'Archivo invalido.',
            )
		)*/

	function validate_lists($data,$field){
		if(empty($data[$field]))return false;

		return true;
	}

	function validate_dni($data){
		//$data["dni"]
	}

	function historial_check_field($field,$value){
		$list = array();		
		foreach($this->belongsTo as $modelname => $item ){
			if($modelname=="Registro")continue;
			$list[$item["foreignKey"]] = $modelname;
		}

		if(in_array($field,array_keys($list))){
			$first = $this->$list[$field]->find("first",array("columns"=>"nombre","recursive"=>-1,"conditions"=>array("id"=>$value)));
			if(!empty($first))$value = $first[$list[$field]]["nombre"];
		} 

		return $value;
	}


	function beforeSave(){
		if(isset($this->data["Registro"]["list3"])){
			$this->data["Registro"]["ubigeo_id"] = $this->data["Registro"]["list3"];
		}		

		if(isset($this->data["Registro"]["cese_fecha"]) && 
			!empty($this->data["Registro"]["cese_fecha"]) && 
			!is_array($this->data["Registro"]["cese_fecha"]))
		{
			if( strpos($this->data["Registro"]["cese_fecha"],"/") !== false ){
				list($d,$m,$y) = explode("/",$this->data["Registro"]["cese_fecha"]);
				$this->data["Registro"]["cese_fecha"] = $y."-".$m."-".$d;
			}
		}	


		$checklist = array();
		if(isset($this->data["Registro"]["org5"]))$checklist[] = $this->data["Registro"]["org5"];
		if(isset($this->data["Registro"]["org4"]))$checklist[] = $this->data["Registro"]["org4"];
		if(isset($this->data["Registro"]["org3"]))$checklist[] = $this->data["Registro"]["org3"];
		if(isset($this->data["Registro"]["org2"]))$checklist[] = $this->data["Registro"]["org2"];
		if(isset($this->data["Registro"]["org1"]))$checklist[] = $this->data["Registro"]["org1"];

		foreach($checklist as $val){
			if(!empty($val)){
				$organo_id = $val;
				$this->data["Registro"]["organo_id"] = $organo_id;
				//ClassRegistry::getObject('controller')->_flash($organo_id);
				break;
			}
		}

		if($this->exists()){
			$copynewdata = $this->data[$this->name];
			if(!empty($copynewdata["file"]["name"]))$copynewdata["archivo"] = $copynewdata["file"]["name"];
			$olddata = $this->find("first",array("conditions"=>array("id"=>$this->id),"recursive"=>-1));

			foreach($olddata[$this->name] as $field => $value){
				if(isset($copynewdata[$field]) &&($copynewdata[$field] == $value)){
					unset($copynewdata[$field]);
				}
			}

			//var_dump($copynewdata);exit;

			if(!empty($copynewdata)){
				App::import("Model","HistorialCampo");
				$hc = new HistorialCampo();
				foreach($copynewdata as $field => $value){
					if(in_array($field,array("registro_id","id","created","modified","org5","org4","org3","org2","org1","list3","list2","list1")))continue;
					if(is_array($value))continue;
					//if(($field=="archivo")&&preg_match($value,"/[^A-Za-z0-9.]/"))continue;
					$value = $this->historial_check_field($field,$value);
					$hc->save(array("autor_id"   =>Credentials::get("__credentials.Login.id"),
									"registro_id"=>$this->id,
									"tabla"      =>$this->useTable,
									"tabla_fila_id"=>$this->id,
									"campo"      => $field,
									"accion" 	 => "editar",
									"valor"      => $value));
					$hc->id = null;
				}
				$hc = null;
			}
		} 

		return parent::beforeSave();
	}


	function read($kk = null,$id){
		$data = parent::read($kk,$id);
		App::import("Model","Ubigeo");
		$u = new Ubigeo();
		$details = $u->distrito($data["Registro"]["ubigeo_id"]);

		//var_dump($details);

		$data["Registro"]["UbiData"] = $details;

		$data["Registro"]["list1"] = $details["dpto"]["id"];
		$data["Registro"]["list2"] = $details["prov"]["id"];
		$data["Registro"]["list3"] =  $data["Registro"]["ubigeo_id"];

		if(!empty($data["Registro"]["cese_fecha"])){		
			list($y,$m,$d) = explode("-",$data["Registro"]["cese_fecha"]);
			$data["Registro"]["cese_fecha"] = $d."/".$m."/".$y;
		}

		return $data;
	}

	function afterSave($created = false){
		if($created){
				App::import("Model","HistorialCampo");
				$hc = new HistorialCampo();
				foreach($this->data[$this->name] as $field => $value){
					if(in_array($field,array("registro_id","id","created","modified","org5","org4","org3","org2","org1","list3","list2","list1")))continue;
					if(is_array($value))continue;
					$value = $this->historial_check_field($field,$value);
					$hc->save(array("autor_id"   =>Credentials::get("__credentials.Login.id"),
									"registro_id"=>$this->id,
									"tabla"      =>$this->useTable,
									"tabla_fila_id"=>$this->id,
									"campo"      => $field,
									"accion" 	 => "agregar",
									"valor"      => $value));
					$hc->id = null;
				}
				$hc = null;
		} 


		App::import("Model","Vacante");
		$v = new Vacante();

		if($created && isset($this->data["Registro"]["organo_id"])&& isset($this->data["Registro"]["area_id"])){
			$vacante = $v->find("first",array("conditions"=>array(
				"Vacante.organo_id" => $this->data["Registro"]["organo_id"],
				"Vacante.area_id"   => $this->data["Registro"]["area_id"],
				"Vacante.completado !=" => 1
			 )));
			if($vacante){
				$v->id = $vacante["Vacante"]["id"];
				$v->saveField("completado",1);
				$v->saveField("ingresante_id",$this->id);
				$v->saveField("fecha_reemplazo",date("Y-m-d H:i:s"));
			}
		}

		
		if(!$created && isset($this->data["Registro"]["tipo_personal_id"]) && in_array($this->data["Registro"]["tipo_personal_id"],array(2,3,5,6,7,8,9,10,11,12,13))){
			$check = $v->find("first",array("conditions"=>array(
				"Vacante.organo_id"  => $this->data["Registro"]["organo_id"],
				"Vacante.area_id"    => $this->data["Registro"]["area_id"],
				"Vacante.saliente_id"=>$this->id
			 )));
			if(!$check){
				$v->id = null;
				$v->save(array("organo_id"=>$this->data["Registro"]["organo_id"],"area_id" => $this->data["Registro"]["area_id"],"saliente_id"=>$this->id,"completado"=>0));
			}
		}	

		if($this->save_historial == true){
			/*App::import("Model","Historial");
			$historial = new Historial();
			$copy = $this->data["Registro"];
			$copy["registro_id"] = $this->id;
			unset($copy["id"]);
			$copy["autor_id"] = Credentials::get("__credentials.Login.registro_id");
			$status = $historial->save($copy);*/
		}
		//var_dump($this->data,$status);exit;
		$v = null;
		return parent::afterSave();
	}

	function findBasic($id){
		return $this->find("first",array("contain"=>false,"recursive"=>-1,"fields"=>"Registro.id,Registro.fullname,Registro.dni,Registro.apellido_paterno,Registro.apellido_materno,Registro.nombres","conditions"=>array("id"=>$id)));
	}


	function upload(){

		if(!empty($this->data['Registro']['filename']) && !empty($this->data['Registro']['filename']['name'])){
			$this->data['Registro']['filedata'] = $this->data['Registro']['filename'];
			$this->data['Moh']['filename'] = $this->data['Registro']['filedata']['name'];
			move_uploaded_file($this->data['Registro']['filedata']['tmp_name'],
			Configure::read('registros_fotos').$this->data['Registro']['filedata']['name']);
		}



	}
}
?>
