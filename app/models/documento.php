<?php
class Documento extends AppModel {

	var $name = 'Documento';
	var $useTable = 'documentos';

	var $order = "Documento.fecha DESC";
/*
    public $validate = array(
        'first_name' => array(
            'rule' => 'notEmpty',
            'message' => 'A first name is required'
        ),
        'last_name' => array(
            'rule' => 'notEmpty',
            'message' => 'A last name is required'
        )
    );
*/


	public $actsAs =
	 array('FileModel'=>
		    array(
		        'dir'=>array('uploads'),
		        'file_field'=>array('file'),
		        'file_db_file'=>array('archivo')
		        )
		  );

	var $belongsTo = array(
		'Registro' => array(
			'className' => 'Registro',
			'foreignKey' => 'registro_id',
			'conditions' => '',
			'fields' => 'Registro.id,Registro.nombres,Registro.apellido_paterno,Registro.apellido_materno',
			'order' => ''
		),
		'TipoDocumento' => array(
			'className' => 'TipoDocumento',
			'foreignKey' => 'tipo_documento_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'TipoOficio' => array(
			'className' => 'TipoOficio',
			'foreignKey' => 'tipo_oficio_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'CatDocumento' => array(
			'className' => 'CatDocumento',
			'foreignKey' => 'cat_documento_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		));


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
		if(isset($this->data["Documento"]) && isset($this->data["Documento"]["nro_ficha"])){
			$this->data["Documento"]["nro_ficha"] = mb_strtoupper($this->data["Documento"]["nro_ficha"], 'UTF-8');
		}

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
					$value = $this->historial_check_field($field,$value);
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

		//var_dump($this->data);
		if(isset($this->data["Documento"]["registro_id"])){
			$r1 = $this->find("all",array("recursive"=>-1,"columns"=>"Documento.id,Documento,fecha","conditions"=>array("Documento.registro_id"=>$this->data["Documento"]["registro_id"],"Documento.cat_documento_id"=>18)));
			$r2 = $this->find("all",array("recursive"=>-1,"columns"=>"Documento.id,Documento,fecha","conditions"=>array("Documento.registro_id"=>$this->data["Documento"]["registro_id"],"Documento.cat_documento_id"=>7)));
			$c1 = $c2 = 0;
			if($r1)$c1 = count($r1);
			if($r2)$c2 = count($r2);
			$reg = new Registro();
			$reg->save_historial = false;
			$reg->id = $this->data["Documento"]["registro_id"];
			$reg->saveField("horas_tardanzas",$c1);
			$reg->saveField("permisos_particulares",$c2);
		}
		return parent::afterSave();
	}

}
?>
