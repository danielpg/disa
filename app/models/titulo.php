<?php
class Titulo extends AppModel {

	var $name = 'Titulo';
	var $useTable = 'titulos';

	var $order = "Titulo.fecha DESC";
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
		));

	function beforeSave(){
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

		return true;
	}

}
?>
