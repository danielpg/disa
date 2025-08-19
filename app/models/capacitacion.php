<?php
class Capacitacion extends AppModel {
	public $name = "Capacitacion";
	public $useTable = 'capacitaciones';

	var $order = "Capacitacion.fecha DESC";
	
	public $validate = array(
		'horas_academicas' => array(
		    'rule'    => 'numeric',
		    'message' => 'Solo valores numericos.'
		),
		'creditos' => array(
			'allowEmpty' => true,
		    'rule'    => 'numeric',
		    'message' => 'Solo valores numericos.'
		),
		'nombre' => array(
		    'rule'    => 'notEmpty',
		    'message' => 'No dejar en blanco.'
		),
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
		)
	);

 
	public $actsAs =
	 array('FileModel'=>
		    array(
		        'dir'     => array('uploads'),
		        'file_field'=>array('file'),
		        'file_db_file'=>array('archivo')
		        )
		  );

	var $belongsTo = array(
		'TipoCapacitacion' => array(
			'className' => 'TipoCapacitacion',
			'foreignKey' => 'tipo_capacitacion_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'AreaCapacitacion' => array(
			'className' => 'AreaCapacitacion',
			'foreignKey' => 'area_capacitacion_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Registro' => array(
			'className' => 'Registro',
			'foreignKey' => 'registro_id',
			'conditions' => '',
			'fields' => 'Registro.id,Registro.nombres,Registro.apellido_paterno,Registro.apellido_materno',
			'order' => ''
		));

	//$value = $this->historial_check_field($field,$value);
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
		//var_dump($this->data[$this->name]);
		if($this->exists()){
			$copynewdata = $this->data[$this->name];
			if(!empty($copynewdata["file"]["name"]))$copynewdata["archivo"] = $copynewdata["file"]["name"];
			$olddata = $this->find("first",array("conditions"=>array("id"=>$this->id),"recursive"=>-1));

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
					$value = $this->historial_check_field($field,$value);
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
			$value = $this->historial_check_field($field,$value);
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
					$value = $this->historial_check_field($field,$value);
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

		//var_dump($created,$this->data[$this->name]);
		//exit;
		if(isset($this->data["Capacitacion"]["registro_id"])){
			$total = $this->find('first', array('fields' => array('COUNT(*) AS tcount','SUM(Capacitacion.creditos) AS tcreditos','SUM(Capacitacion.horas_academicas) AS thoras'),
												 'conditions'=>array('Capacitacion.registro_id'=>$this->data["Capacitacion"]["registro_id"])
			));

			//var_dump($total);exit;
			if($total){
				App::import("Model","Registro");
				$obj = new Registro();
				$obj->save_historial = false;
				$obj->id = $this->data["Capacitacion"]["registro_id"];
				$obj->saveField("nro_capacitaciones",(int)$total[0]["tcount"]);
				$obj->saveField("total_creditos",(int)$total[0]["tcreditos"]);
				$obj->saveField("horas_academicas",(int)$total[0]["thoras"]);
			}
		}
		return true;
	}

}
?>
