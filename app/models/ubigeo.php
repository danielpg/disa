<?php
class Ubigeo extends AppModel {
	var $displayField = 'nombre';
	var $name = 'Ubigeo';
	var $useTable = "ubigeos";

	function distrito($id){
		$item = $this->read(null,$id);

		//var_Dump($item);
		$dpto = $this->find("first",array("conditions"=>array("AND"=>array("Ubigeo.codprov"=>"00","Ubigeo.coddpto"=>$item["Ubigeo"]["coddpto"],"Ubigeo.coddist"=>"00"))));		
		$prov = $this->find("first",array("conditions"=>array("AND"=>array("Ubigeo.coddpto"=>$item["Ubigeo"]["coddpto"],"Ubigeo.codprov ="=>$item["Ubigeo"]["codprov"],"Ubigeo.coddist"=>"00"))));//


		return array("dist"=>$item["Ubigeo"],"prov"=>$prov["Ubigeo"],"dpto"=>$dpto["Ubigeo"]);
	}
	
}
?>
