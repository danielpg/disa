<?php
class Dependiente extends AppModel {

	var $name = 'Dependiente';
	var $useTable = 'dependientes';

	//var $order = "Dependiente.fecha DESC";
/*
	var $belongsTo = array(
		'Registro' => array(
			'className' => 'Registro',
			'foreignKey' => 'saliente_id',
			'conditions' => '',
			'fields' => 'Registro.id,Registro.nombres,Registro.apellido_paterno,Registro.apellido_materno',
			'order' => ''
		)
	);*/

	public $actsAs =
	 array('FileModel'=>
		    array(
		        'dir'     => array('uploads'),
		        'file_field'=>array('file'),
		        'file_db_file'=>array('discapacidad_archivo')
		        )
		  );

	var $validate = array(
        'nombres' => array(
			'allowEmpty' => false,
			'rule' => '/^[^1234567890!"#\[\]$%&¡\{\}*@¿_:;,.-\s$]/i',
			'message' => 'Valores invalidos.'
		),
        'ap_paterno' => array(
			'allowEmpty' => false,
			'rule' => '/^[^1234567890!"#\[\]$%&¡\{\}*@¿_:;,.-\s$]/i',
			'message' => 'Valores invalidos.'
		),
        'ap_materno' => array(
			'allowEmpty' => false,
			'rule' => '/^[^1234567890!"#\[\]$%&¡\{\}*@¿_:;,.-\s$]/i',
			'message' => 'Valores invalidos.'
		));

	function beforeSave(){
		if($this->exists()){
			$copynewdata = $this->data[$this->name];
			if(!empty($copynewdata["file"]["name"]))$copynewdata["archivo"] = $copynewdata["file"]["name"];
			$olddata = $this->find("first",array("conditions"=>array("id"=>$this->id),"recursive"=>-1));
			//var_dump($oldata);exit;
			foreach($olddata[$this->name] as $field => $value){
				if(isset($copynewdata[$field]) &&($copynewdata[$field] == $value)){
					unset($copynewdata[$field]);
				}
			}

			if(!empty($copynewdata)){
				App::import("Model","HistorialCampo");
				$hc = new HistorialCampo();
				foreach($copynewdata as $field => $value){
					if(in_array($field,array("registro_id","id","created","modified")))continue;
					if(is_array($value))continue;
					if(!isset($this->data[$this->name]["registro_id"]))continue;
					//if(($field=="archivo")&&preg_match($value,"/[^A-Za-z0-9.]/"))continue;
					$hc->save(array("autor_id"   =>Credentials::get("__credentials.Login.id"),
									"registro_id"=>$this->data[$this->name]["registro_id"],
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

	function beforeDelete(){
		$olddata = $this->find("first",array("conditions"=>array("id"=>$this->id),"recursive"=>-1));
		App::import("Model","HistorialCampo");
		$hc = new HistorialCampo();
		foreach($olddata[$this->name] as $field => $value){
			if(in_array($field,array("registro_id","id","created","modified")))continue;
			if(is_array($value))continue;
			$hc->save(array("autor_id"   =>Credentials::get("__credentials.Login.id"),
							"registro_id"=>$olddata[$this->name]["registro_id"],
							"tabla"      =>$this->useTable,
							"tabla_fila_id"=>$olddata[$this->name]["id"],
							"campo"      => $field,
							"accion" 	 => "eliminar",
							"valor"      => $value));
			$hc->id = null;
		}
		$hc = null;
		return true;
	}


	function afterSave($created){
		if($created){
				App::import("Model","HistorialCampo");
				$hc = new HistorialCampo();
				//if(!empty($this->data[$this->name]["file"]["name"]))$this->data[$this->name]["archivo"] = $copynewdata["file"]["name"];
				foreach($this->data[$this->name] as $field => $value){
					if(in_array($field,array("registro_id","id","created","modified")))continue;
					if(is_array($value))continue;

					$hc->save(array("autor_id"   =>Credentials::get("__credentials.Login.id"),
									"registro_id"=>$this->data[$this->name]["registro_id"],
									"tabla"      =>$this->useTable,
									"tabla_fila_id"=>$this->id,
									"campo"      => $field,
									"accion" 	 => "agregar",
									"valor"      => $value));
					$hc->id = null;
				}
				$hc = null;
		} 

		if(isset($this->data["Dependiente"]["registro_id"])){
			$count = $this->find("count",array("recursive"=>-1,"conditions"=>array("relacion"=>"HIJO(A)","id"=>$this->id)));
			App::import("Model","Registro");
			$r = new Registro;
			$r->id = $this->data["Dependiente"]["registro_id"];
			$r->save_historial = false;
			$r->saveField("nro_hijos",(int)$count);
		}
		return true;
	}

}
?>
