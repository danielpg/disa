<?php
class RegistrosController extends AppController {

	var $name = 'Registros';

    var $helpers = array('Form', 'Alaxos.AlaxosForm', 'Alaxos.AlaxosHtml');
    var $components = array('Alaxos.AlaxosFilter');

	function beforeFilter(){
		parent::beforeFilter();

		App::import("Model","Campo");
		$this->Campo = new Campo();
		App::import("Model","Documento");
		$this->Documento = new Documento();
		if($this->action=="index" || $this->action == "vacantes" || $this->action == "cubiertos"){
			$selected_organo = false;
			$checklist = array();
			if(isset($this->params["form"]["list5"]))$checklist[] = $this->params["form"]["list5"];
			if(isset($this->params["form"]["list4"]))$checklist[] = $this->params["form"]["list4"];
			if(isset($this->params["form"]["list3"]))$checklist[] = $this->params["form"]["list3"];
			if(isset($this->params["form"]["list2"]))$checklist[] = $this->params["form"]["list2"];
			if(isset($this->params["form"]["list1"]))$checklist[] = $this->params["form"]["list1"];

			foreach($checklist as $val){
				if(!empty($val)){
					$organo_id = $val;
					$selected_organo = $organo_id;
					break;

				}
			}

			if(empty($selected_organo)){
				$selected_organo = Credentials::get("__credentials.Registro.organo_id");
			}

			$this->params["data"]["Registro"]["organo_id"] = $selected_organo;
			$this->data["Registro"]["organo_id"] = $selected_organo;
		}
	}

/*
		truncate distritos;truncate provincias;truncate departamentos;

update departamentos set fecha_creacion = '2013-02-25 00:00:00',fecha_modificacion = '2013-02-25 00:00:00';
update provincias set fecha_creacion = '2013-02-25 00:00:00',fecha_modificacion = '2013-02-25 00:00:00';
update distritos set fecha_creacion = '2013-02-25 00:00:00',fecha_modificacion = '2013-02-25 00:00:00';

*/

	function exutt(){
		exit;
		header('Content-Type: text/html; charset=utf-8');
		App::import("Model","Ubigeo");
		$u = new Ubigeo;
		//$r = $u->find("all");
		$r = $u->find("all");
		foreach($r as $item){
			$u->id = $item["Ubigeo"]["id"];
			//echo $item["Ubigeo"]["nombre"];
			$u->saveField("nombre",mb_convert_encoding($item["Ubigeo"]["nombre"],"Windows-1252","UTF-8" ));
		}
	}

	function exubis(){
		exit;
		header('Content-Type: text/html; charset=utf-8');
		App::import("Model","Ubigeo");
		$u = new Ubigeo;
		//$r = $u->find("all");
		/*$r = $u->find("all");
		foreach($r as $item){
			$u->id = $item["Ubigeo"]["id"];
			//echo $item["Ubigeo"]["nombre"];
			$u->saveField("nombre",mb_convert_encoding($item["Ubigeo"]["nombre"],"Windows-1252","UTF-8" ));
		}

		exit;*/
/*
		App::import("Model","Ubigeo");
		$u = new Ubigeo;
		$r = $u->find("all",array("conditions"=>array("coddpto !="=>"00","codprov"=>"00","coddist"=>"00")));
		$list_deps = $list_provs = array();

		$dd = mysql_connect('localhost', 'root', '1234');
		mysql_select_db("digete");
		mysql_query("SET NAMES utf8");

		//mb_convert_encoding($str, "UTF-8", "ISO-8859-1");

		foreach($r as $item){
			mysql_query("INSERT INTO departamentos (codigo,nombre) VALUES ('".$item["Ubigeo"]["coddpto"]."','".$item["Ubigeo"]["nombre"]."')",$dd);
			$list_deps[(string)$item["Ubigeo"]["coddpto"]] = mysql_insert_id($dd);
		}

		$r = $u->find("all",array("conditions"=>array("coddpto !="=>"00","codprov !="=>"00","coddist"=>"00")));
		foreach($r as $item){
			mysql_query("INSERT INTO provincias (codigo,nombre,departamento_id)
						 VALUES ('".$item["Ubigeo"]["codprov"]."','".$item["Ubigeo"]["nombre"]."',".$list_deps[(string)$item["Ubigeo"]["coddpto"]].")",$dd);
			$list_provs[$item["Ubigeo"]["coddpto"].$item["Ubigeo"]["codprov"]] = mysql_insert_id($dd);
		}

		$r = $u->find("all",array("conditions"=>array("coddpto !="=>"00","codprov !="=>"00","coddist !="=>"00")));
		foreach($r as $item){
			mysql_query("INSERT INTO distritos (codigo,nombre,provincia_id)
						 VALUES ('".$item["Ubigeo"]["coddist"]."','".$item["Ubigeo"]["nombre"]."',".$list_provs[$item["Ubigeo"]["coddpto"].$item["Ubigeo"]["codprov"]].")",$dd);
		}
*/
	}

	function stup(){
		exit;

		App::import("Model","Organo");
		$this->Organo = new Organo();
		$this->Organo->recursive = -1;
		$r = $this->Organo->find("all");
		foreach($r as $item){
			$this->Organo->id = $item["Organo"]["id"];
			$this->Organo->saveField("nombre",mb_strtoupper($item["Organo"]["nombre"],"UTF-8"));
			$this->Organo->id = null;
		}
		die("ECHO");
		exit;
	}

	function testname(){
		App::import("Model","Registro");
		$o = new Registro();
		$r = $o->find("all",array("conditions"=>array("Registro.apellido_materno"=>"PATIÑO")));
		var_dump($r);
		exit;
	}


	function index() {


/*
		echo Inflector::Camelize("trabajadores_unidades")."___";
		echo Inflector::Singularize("trabajadores_unidades")."___";
		echo Inflector::Pluralize("centro_educativo")."___";
		echo Inflector::classify("centros_educativos")."___";
		echo Inflector::classify("trabajadores_unidades")."___";
		echo Inflector::classify("codigos_locales")."___";
		echo Inflector::tableize("CentrosEducativo")."___";
*/
		$this->Registro->recursive = 0;
		//$this->set('registros', $this->paginate());
		App::import("Model","Organo");
		App::import("Model","TipoPersonal");
		App::import("Model","Condicion");
		App::import("Model","Cargo");
		App::import("Model","Pension");
		App::import("Model","Regimen");

		$this->Organo      = new Organo();
		$this->TipoPersonal= new TipoPersonal();
		$this->Cargo     = new Cargo();
		$this->Condicion = new Condicion();
		$this->Pension     = new Pension();
		$this->Regimen = new Regimen();

		//$xx = $this->Organo->find("first");
		//var_dump($xx["Organo"]);

		//$cu_data_organo["Organo"]["lft"],"rght <="=>$cu_data_organo["Organo"]["rght"]),null,null,"__"));
		$this->AlaxosFilter->set_auto_append_wildcard_characters(true);
		$conditions = $this->AlaxosFilter->get_filter();


		if(empty($conditions)){
			//$conditions = $conditions2;
		} else {

			foreach($conditions as $int => $item){
				$item = trim($item);
				if(empty($item)){
					unset($conditions[$int]);
				} else {
					$conditions[$int] = $item;
				}
			}
		}

		//var_dump($conditions);

		$cu_data_organo = $this->Organo->findById($this->params["data"]["Registro"]["organo_id"]);
		unset($conditions["Registro.organo_id"]);
		$conditions["Organo.lft >="] = $cu_data_organo["Organo"]["lft"];
		$conditions["Organo.rght <="] = $cu_data_organo["Organo"]["rght"];

		$this->set('registros', $this->paginate($this->Registro,$conditions));
		
		//'fields' => array('Model.field1'),
		/*
        $this->Post->recursive = 1;
        $this->Post->virtualFields = array('user_display_name' => "\"User\".lastname||' '||\"User\".firstname");
        $this->set('posts', $this->paginate($this->Post, $this->AlaxosFilter->get_filter()));
		*/
	
		//var_dump($_SESSION);

		$this->set("tipo_personal_data",$this->TipoPersonal->find("list"));
		$this->set("cargo_data",$this->Cargo->find("list"));
		$this->set("organo_data",$this->Organo->generatetreelist($conditions,null,null,"__"));
		$this->set("condicion_data",$this->Condicion->find("list"));
		$this->set("user_organo_id",$this->params["data"]["Registro"]["organo_id"]);

		$this->set("regimen_data",$this->Regimen->find("list"));
		$this->set("pension_data",$this->Pension->find("list"));

	}

	function autocomplete(){
		header('Content-Type: text/html; charset=utf-8');
		$search = "";
		$this->autoRender = false;
		$this->Registro->recursive = -1;
		$term = trim($this->params["url"]["term"]);
		$parts = explode(" ",$term);
		//exit;
		if(is_numeric($term)){
			$cd = array("Registro.dni =" => $term 	);
		} elseif(count($parts)==1){
			$cd = array("Registro.apellido_paterno LIKE" => "%".$term."%");
		} elseif(count($parts)>1){
			$cd = array("AND" => array (
								"Registro.apellido_paterno LIKE" => "%".$parts[0]."%",
								"Registro.apellido_materno LIKE" => "%".$parts[1]."%"
								  )
					);
		} else {
			$cd = array("Registro.apellido_paterno LIKE" => "%".$term."%");
		}

		$data = $this->Registro->find("all",array("fields"=>"Registro.id,Registro.dni,Registro.fullname",
										  "limit"=>20,
										  "conditions"=>$cd
												)		
				);

		//var_dump($cd);		
		$list = array();
		foreach($data as $item){
			$list[] = $item["Registro"];
		}
		echo json_encode($list);
		exit;
	}

	function activo_autocomplete(){
		header('Content-Type: text/html; charset=utf-8');
		$search = "";
		$this->autoRender = false;
		$this->Registro->recursive = -1;
		$term = trim($this->params["url"]["term"]);
		$parts = explode(" ",$term);
		//exit;
		if(is_numeric($term)){
			$cd = array("Registro.dni =" => $term 	);
		} elseif(count($parts)==1){
			$cd = array("Registro.apellido_paterno LIKE" => "%".$term."%");
		} elseif(count($parts)>1){
			$cd = array("AND" => array (
								"Registro.apellido_paterno LIKE" => "%".$parts[0]."%",
								"Registro.apellido_materno LIKE" => "%".$parts[1]."%"
								  )
					);
		} else {
			$cd = array("Registro.apellido_paterno LIKE" => "%".$term."%");
		}

		$cd["Registro.tipo_personal_id ="] = TP_ACTIVO;

		$data = $this->Registro->find("all",array("fields"=>"Registro.id,Registro.dni,Registro.fullname",
										  "limit"=>20,
										  "conditions"=>$cd
												)		
				);

		//var_dump($cd);		
		$list = array();
		foreach($data as $item){
			$list[] = $item["Registro"];
		}
		echo json_encode($list);
		exit;
	}

	function registro_to_vacante(){
		//$vacante_id = $this->params["url"]["vacante_id"];
		//$registro_id = $this->params["url"]["registro_id"];

		$vacante_id = $this->data["vacante_id"];
		$registro_id = $this->data["registro_id"];

		if(empty($vacante_id ) || empty($registro_id)){
			$this->_flash("No selecciono registro.");
			$this->redirect(array('action' => 'vacantes'));
			exit;
		}
		App::import("Model","Movimiento");
		$this->Movimiento = new Movimiento();

		App::import("Model","Vacante");
		$this->Vacante = new Vacante();
		$vacante = $this->Vacante->read(null,$vacante_id);
		if($vacante["Vacante"]["completado"] == 1){
			$this->_flash("No selecciono registro.");
			$this->redirect(array('action' => 'vacantes'));
			//echo 0;
			exit;
		}

		$this->Vacante->id = $vacante["Vacante"]["id"];
		$this->Vacante->save(array("Vacante"=>array(
				"completado"=>1,
				"ingresante_id" => $registro_id,
				"fecha_reemplazo" =>date("Y-m-d H:i:s")
				))
				,false);
	
		$registro = $this->Registro->read(null,$registro_id);
		$this->Registro->save_historial = false;
		$this->Registro->id = $registro_id;
		$this->Registro->saveField("organo_id",$vacante["Vacante"]["organo_id"]);
		$this->Registro->saveField("area_id",$vacante["Vacante"]["area_id"]);

		$this->Movimiento->save(array("Movimiento"=>array(
				"organo_id"=>$registro["Registro"]["organo_id"],
				"final_organo_id"  =>$vacante["Vacante"]["organo_id"],
				"condicion_id"=>$registro["Registro"]["condicion_id"],
				"final_condicion_id"=>$registro["Registro"]["condicion_id"],
				"registro_id" => $registro_id,
				"autor_id" => Credentials::get("__credentials.Login.registro_id"),
				"tipo_personal_id" => $registro["Registro"]["tipo_personal_id"]
				))
				,false);
		
		$this->_flash("Se cubrio vacante.","success");
		$this->redirect(array('action' => 'cubiertos'));
		//echo 1;
		exit;

		//$this->_flash("Se guardo registro incompleto temporalmente.");
		//$this->redirect(array('action' => 'index'));

	}

	function historial_list($id){
		App::import("Model","Historial");
		$this->Historial      = new Historial();
		$list = $this->Historial->find("all",array("conditions"=>array("registro_id" => $id)));
		$this->set("registros",$list);
	}

	function historial_campo($id){
		App::import("Model","HistorialCampo");
		$this->HistorialCampo      = new HistorialCampo();
		$list = $this->HistorialCampo->find("all",array("conditions"=>array("HistorialCampo.registro_id" => $id)));
		//$this->set("registros",$list);
		$this->set('registros', $this->paginate($this->HistorialCampo,array("HistorialCampo.registro_id" => $id)));



	}

	function historial_view($id){
		App::import("Model","Historial");
		$this->Historial      = new Historial();

		$campos = $this->Campo->find('all',array("conditions"=>array("Campo.tabla"=>"registros")));
		$this->set('campos',$campos);

		$this->set('registro', $this->Historial->read(null, $id));
	}

	function intro(){

	}

	function combo_organos(){
		header('Content-Type: text/html; charset=utf-8');
		$items = array();

		if(!isset($this->params["url"]["id"])){
			$r = array("1","DISA LIMA SUR");
			$items[] = array($r[0],$r[1]);

		} else {
			App::import("Model","Organo");
			$org = new Organo;
			//$org->find("list",array("conditions"=>"Codigo"));
			$data = $org->children($this->params["url"]["id"],true);
			$copy_data = $data;
			$new_data = array();
			foreach($data as $item){
				if($item["Organo"]["tipo"] == 3){
					$sub = $org->children($item["Organo"]["id"],true);
					$new_data[] = $item;
					foreach($sub as $citem){
						if($citem["Organo"]["tipo"] == 4){	
							$citem["Organo"]["nombre"] = "__".$citem["Organo"]["nombre"];
							$new_data[] = $citem;
						}
					}
				}
			}

			if(!empty($new_data)){
				$data = $new_data;
			}
			
			if(empty($data)){
				//$items[] = array("0","-");

			} else {
				foreach($data as $sub){
					$items[] = array($sub["Organo"]["id"],$sub["Organo"]["nombre"]);
				}
			}
		}


		echo json_encode($items);
		exit;
	}

	function combo_tipodocumentos(){
		header('Content-Type: text/html; charset=utf-8');
		$items = array();
			App::import("Model","TipoDocumento");
			$org = new TipoDocumento;
			//$org->find("list",array("conditions"=>"Codigo"));
			
		if(empty($this->params["url"]["id"])){
			$data = array();

		} else {
			$data =$org->find("all",array("conditions"=>array("cat_documento_id"=>$this->params["url"]["id"])));


		}


			
			if(empty($data)){
				$items[] = array("0","-");

			} else {
				foreach($data as $sub){
					$items[] = array($sub["TipoDocumento"]["id"],$sub["TipoDocumento"]["nombre"]);
				}
			}

		echo json_encode($items);
		exit;
	}

	function combo_oficinas(){
		header('Content-Type: text/html; charset=utf-8');
		$items = array();
			App::import("Model","Area");
			$org = new Area;
			//$org->find("list",array("conditions"=>"Codigo"));
			
		if(empty($this->params["url"]["id"])){
			echo "<option value='0'>-- Seleccione --</option>";
			exit;
		} else {
			$data =$org->find("all",array("conditions"=>array("organo_id"=>$this->params["url"]["id"])));
			if(empty($data)){
				echo "<option value='0'>-- Vacio --</option>";
				exit;
			}
	
		}

		foreach($data as $item){
			echo "<option value='".$item["Area"]["id"]."'>".$item["Area"]["nombre"]."</option>";
		}

		exit;
	}

	function ubigeos(){
		header('Content-Type: text/html; charset=utf-8');
		App::import("Model","Ubigeo");
		$org = new Ubigeo();
		
		/*$res = $org->find("all");
		foreach($res as $sub){
			$org->id = $sub["Ubigeo"]["id"];
			$org->saveField("nombre",mb_convert_encoding($sub["Ubigeo"]["nombre"], "UTF-8","ISO-8859-1"));
		}*/

		$items = array();

		if(!isset($this->params["url"]["id"])){
			$data = $org->find("all",array("conditions"=>array("AND"=>array("Ubigeo.codprov"=>"00","Ubigeo.coddist"=>"00"))));
			foreach($data as $sub){
				$items[] = array($sub["Ubigeo"]["id"],$sub["Ubigeo"]["nombre"]);
			}
		

		} else {
			$item = $org->find("first",array("conditions"=>array("Ubigeo.id"=>$this->params["url"]["id"])));
			if($item["Ubigeo"]["codprov"]=="00"){
				$data = $org->find("all",array("conditions"=>array("AND"=>array("Ubigeo.coddpto"=>$item["Ubigeo"]["coddpto"],"Ubigeo.coddist"=>"00","Ubigeo.codprov !="=>"00"))));
			} else {
				$data = $org->find("all",array("conditions"=>array("AND"=>array("Ubigeo.codprov"=>$item["Ubigeo"]["codprov"],"Ubigeo.coddpto"=>$item["Ubigeo"]["coddpto"],"Ubigeo.coddist !="=>"00"))));
			}		//var_dump($data);

			if(empty($data)){

			} else {
				foreach($data as $sub){
					//$items[] = array($sub["Ubigeo"]["id"],mb_convert_encoding($sub["Ubigeo"]["nombre"], "UTF-8","ISO-8859-1"));
					$items[] = array($sub["Ubigeo"]["id"],$sub["Ubigeo"]["nombre"]);
				}
			}
		}
		echo json_encode($items);
		exit;
	}

	function print_view($id){
		$this->view($id);
	}

	function view($id = null) {
		if($this->params["isAjax"])$this->layout = false;

		App::import("Model","Capacitacion");
		$this->Capacitacion = new Capacitacion();

		App::import("Model","CatDocumento");
		$this->CatDocumento = new CatDocumento();

		App::import("Model","TipoDocumento");
		$this->TipoDocumento = new TipoDocumento();

		App::import("Model","Dependiente");
		$this->Dependiente = new Dependiente();

		//$docs_obligatorios = array(12=>1,13=>1,14=>1,15=>1,16=>1,17=>1);
		$docs_obligatorios = $this->TipoDocumento->find("list",array("conditions"=>array("obligatorio"=>"1")));

		$dependientes = $this->Dependiente->find("all",array("conditions"=>array("registro_id"=>$id),"order"=>"fecha_nac DESC"));

		$this->Documento->recursive = -1;
		$user_docs = $this->Registro->Documento->find("all",array("conditions"=>array("registro_id"=>$id),"order"=>"Documento.cat_documento_id ASC, fecha DESC"));
		$userlist_docs = array();
		foreach($user_docs as $item){
			$userlist_docs[$item["Documento"]["cat_documento_id"]][] = $item;
		}

		foreach($user_docs as $item){
			if(isset($docs_obligatorios[$item["Documento"]["tipo_documento_id"]])){
				unset($docs_obligatorios[$item["Documento"]["tipo_documento_id"]]);
			}
		}


		$obj_docs = $this->CatDocumento->find("all",array("contain"=>false));
		$re_docs = array();
		foreach($obj_docs as $item){
			$re_docs[$item["CatDocumento"]["id"]] = $item;
		}
	
		//unset$cat_docs[9],2,5,6,18,7

		$cp_docs[9] = $re_docs[9];unset($re_docs[9]);
		$cp_docs[2] = $re_docs[2];unset($re_docs[2]);
		$cp_docs[5] = $re_docs[5];unset($re_docs[5]);
		$cp_docs[6] = $re_docs[6];unset($re_docs[6]);
		$cp_docs[18] = $re_docs[18];unset($re_docs[18]);
		$cp_docs[7] = $re_docs[7];unset($re_docs[7]);

		foreach($re_docs as $i => $l){
			$cp_docs[$i] = $l;
		}

		//var_dump($cp_docs);
		$cat_docs = $cp_docs;

		$registro = $this->Registro->read(null, $id);

		$tipo_docs = $this->TipoDocumento->find("list");

		$caps = $this->Capacitacion->find("all",array("conditions"=>array("registro_id"=>$id),"order"=>"fecha DESC"));

		//var_dump($caps);
		if (!$id) {
			$this->_flash(__('Invalid registro', true));
			$this->redirect(array('action' => 'index'));
		}

		App::import("Model","Titulo");
		$this->Titulo = new Titulo();
		$titulos = $this->Titulo->find("all",array("conditions"=>array("Titulo.registro_id" => $id)));

		App::import("Model","Desempeno");
		$this->Desempeno = new Desempeno();
		$desempenos = $this->Desempeno->find("all",array("conditions"=>array("registro_id"=>$id),"order"=>"periodo DESC"));
		$campos = $this->Campo->find('all',array("conditions"=>array("Campo.tabla"=>"registros")));
		$parents = $this->Registro->Organo->getpath($this->data["Registro"]["organo_id"]);

		$this->set('titulos', $titulos);
		$this->set('campos',$campos);
		$this->set('user_docs',$userlist_docs);
		$this->set('registro', $registro);
		$this->set('capacitaciones', $caps);
		$this->set('docs_obligatorios', $docs_obligatorios);
		$this->set('cat_docs', $cat_docs);
		$this->set('tipo_docs', $tipo_docs);
		$this->set('dependientes', $dependientes);
		$this->set('desempenos', $desempenos);
	

		$mmconditions = array();
		$mmconditions["registro_id"] = $id;
		App::import("Model","Movimiento");
		$this->Movimiento = new Movimiento();
		$movimientos = $this->Movimiento->find("all",array("conditions"=>$mmconditions));

		$this->set("tipo_desplazamientos",array(""=>"",0 => "-",1 =>"DESIGNADO" , 2 => "COMISIONADO", 3 => "DESTACADO",
												4 =>"ENCARGADO",5=>"PERMUTA",6 => "REASIGNACION"));
		$this->set('movimientos', $movimientos);	
	}

	function add() {
		if(isset($this->params["form"]["save_temp"]) && $this->params["form"]["save_temp"] == 1){
			$this->set_save();
			$this->_flash("Se guardo registro incompleto temporalmente.");
			$this->redirect(array('action' => 'index'));
		}

		if(isset($this->data["Titulo"])){
					foreach($this->data["Titulo"] as $i => $item){
						if(empty($item["descripcion"])){
							unset($this->data["Titulo"][$i]);
						} 
					}
		}

		App::import("Model","Organo");
		$this->Organo = new Organo();

		if (!empty($this->data)) {
			$this->Registro->create();
			if ($this->Registro->save($this->data)) {

				App::import("Model","Titulo");
				$this->Titulo = new Titulo();

				if (!empty($this->data)) {
			
					if(isset($this->data["Titulo"])):
						foreach($this->data["Titulo"] as $i => $item){
							if(empty($item["descripcion"])){
								unset($this->data["Titulo"][$i]);
							} else {
								$this->data["Titulo"][$i]["registro_id"] = $this->Registro->id;
								$this->data["Titulo"][$i]["fecha"] = $item["fecha"]["year"]."-01-01";
							}
						}
						$this->Titulo->create();
						if ($this->Titulo->saveAll($this->data["Titulo"])) {

						}
					endif;

				}

				@unlink(APP."/tmp/datatmpsave_".Credentials::get("__credentials.User.id").".data");
				$this->_flash(__('The registro has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				@unlink(APP."/tmp/datatmpsave_".Credentials::get("__credentials.User.id").".data");
				$this->_flash(__('The registro could not be saved. Please, try again.', true));
			}
		}

		$campos = $this->Campo->find('all',array("conditions"=>array("Campo.tabla"=>"registros")));
		$this->set('campos',$campos);

		$organos = $this->Registro->Organo->find('list');
		$cargos = $this->Registro->Cargo->find('list');
		$profesions = $this->Registro->Profesion->find('list');
		$condicions = $this->Registro->Condicion->find('list');
		//$grupoOcupacionals = $this->Registro->GrupoOcupacional->find('list');
		$grupoOcupacionals = $this->Registro->GrupoOcupacional->generatetreelist(null,null,null,"__");
		$nivelOcupacionals = $this->Registro->NivelOcupacional->find('list');
		$tipoPersonals = $this->Registro->TipoPersonal->find('list');
		$estadoCivils = $this->Registro->EstadoCivil->find('list');
		$areas = $this->Registro->Area->find('list');


		$regimens = $this->Registro->Regimen->find('list');
		$pensiones = $this->Registro->Pension->find('list');


		$currentuser_organo = Credentials::get("__credentials.Registro.organo_id");
		$cu_data_organo = $this->Organo->findById($currentuser_organo);

		$this->set("orglist",$this->Organo->generatetreelist(
								array("lft >="=>$cu_data_organo["Organo"]["lft"],"rght <="=>$cu_data_organo["Organo"]["rght"]),null,null,"__"));

		$this->set(compact("regimens","pensiones","areas",'organos', 'cargos', 'profesions', 'condicions', 'grupoOcupacionals', 'nivelOcupacionals', 'tipoPersonals', 'estadoCivils'));

		if($this->exist_save()){
			$this->load_save();
		}


		$direcciones = $this->Registro->Organo->find('list',array("conditions"=>array("tipo"=>ET_MAX)));
		$redes = $this->Registro->Organo->find('list',array("conditions"=>array("tipo"=>ET_RED)));

		$new_redes = array("0" => "-- Seleccione --");
		foreach($redes as $int => $red){
			$new_redes[$int] = $red;
		}

		$this->set("direcciones",$direcciones);
		$this->set("redes",$new_redes);

		if(isset($this->params["url"]["vacante_id"])){
			$this->data["Registro"]["vacante_id"] = $this->params["url"]["vacante_id"];
			App::import("Model","Vacante");
			$v = new Vacante();
			$vdata = $v->read(null,$this->params["url"]["vacante_id"]);
			$this->data["Registro"]["organo_id"] = $vdata["Vacante"]["organo_id"];

			$parents = $this->Organo->getpath($this->data["Registro"]["organo_id"]);
			foreach($parents as $item){
				if($item["Organo"]["tipo"]==2){
					$this->data["Registro"]["org2"] = $item["Organo"]["id"];
				}
				if($item["Organo"]["tipo"]==5){
					$this->data["Registro"]["org4"] = $item["Organo"]["id"];
				}
				if($item["Organo"]["tipo"]==4 || $item["Organo"]["tipo"]==3){
					$this->data["Registro"]["org3"] = $item["Organo"]["id"];
				}
				//var_dump($this->data["Registro"]);
			}

			$this->data["Registro"]["area_id"] = $vdata["Vacante"]["area_id"];
		}

	}


	function exist_save(){
		$check = file_exists(APP."/tmp/datatmpsave_".Credentials::get("__credentials.User.id").".data");
		return $check;
	}

	function set_save(){
		file_put_contents(APP."/tmp/datatmpsave_".Credentials::get("__credentials.User.id").".data",serialize($this->data));
	}

	function load_save(){
		$this->data = unserialize(file_get_contents(APP."/tmp/datatmpsave_".Credentials::get("__credentials.User.id").".data"));
	}

	function del_save(){
		@unlink(APP."/tmp/datatmpsave_".Credentials::get("__credentials.User.id").".data");
		$this->_flash("Se elimino registro incompleto.");
		$this->redirect(array('action' => 'index'));
	}


	function edit($id = null) {
		App::import("Model","Organo");
		$this->Organo = new Organo();

		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid registro', true));
			$this->redirect(array('action' => 'index'));
		}

		if (!empty($this->data)) {
			//var_dump($this->data);exit;

			if ($this->Registro->save($this->data)) {
				App::import("Model","Titulo");
				$this->Titulo = new Titulo();
	
				//var_dump($this->data["Titulo"]);exit;

				foreach($this->data["Titulo"] as $i => $item){
					if(empty($item["descripcion"])){
						unset($this->data["Titulo"][$i]);
					} else {
						if(isset($item["id"])){
							$this->Titulo->id = $item["id"];
						} else {
							$item["registro_id"] = $this->data["Registro"]["id"];
							$this->Titulo->id = null;
							$this->Titulo->create();
						}


						$item["fecha"] = $item["fecha"]["year"]."-01-01";

						$this->Titulo->save(array("Titulo"=>$item));
						$this->Titulo->id = null;
					}
				}

				//exit;

				$this->_flash(__('The registro has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The registro could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Registro->read(null, $id);
		}

		App::import("Model","Dependiente");
		$this->Dependiente = new Dependiente();
		App::import("Model","Titulo");
		$this->Titulo = new Titulo();
		$tttt = $this->Titulo->find("all",array("conditions"=>array("Titulo.registro_id" => $id)));
		foreach($tttt as $item){
			$this->data["Titulo"][] = $item["Titulo"];
		}

		App::import("Model","Desempeno");
		$this->Desempeno = new Desempeno();
		$desempenos = $this->Desempeno->find("all",array("conditions"=>array("registro_id"=>$id),"order"=>"periodo DESC"));
		$this->set('desempenos', $desempenos);
		/*
		App::import("Model","TipoDocumento");
		$this->TipoDocumento = new TipoDocumento();

		$docs_obligatorios = $this->TipoDocumento->find("list",array("conditions"=>array("obligatorio"=>"1")));
		/*foreach($user_docs as $item){
			$userlist_docs[$item["Documento"]["cat_documento_id"]][] = $item;
		}

		foreach($user_docs as $item){
			if(isset($docs_obligatorios[$item["Documento"]["id"]])){
				unset($docs_obligatorios[$item["Documento"]["id"]]);
			}
		}*/

		$dependientes = $this->Dependiente->find("all",array("conditions"=>array("registro_id"=>$id),"order"=>"fecha_nac DESC"));

		$campos = $this->Campo->find('all',array("conditions"=>array("Campo.tabla"=>"registros")));
		$this->set('campos',$campos);	

		$organos = $this->Registro->Organo->find('list');
		$cargos = $this->Registro->Cargo->find('list');
		$profesions = $this->Registro->Profesion->find('list');
		$condicions = $this->Registro->Condicion->find('list');
		//$grupoOcupacionals = $this->Registro->GrupoOcupacional->find('list');
		$grupoOcupacionals = $this->Registro->GrupoOcupacional->generatetreelist(null,null,null,"__");
		$nivelOcupacionals = $this->Registro->NivelOcupacional->find('list');
		$tipoPersonals = $this->Registro->TipoPersonal->find('list');
		$estadoCivils = $this->Registro->EstadoCivil->find('list');
		$areas = $this->Registro->Area->find('list');
		$espmedicas = $this->Registro->EspecialidadMedica->find('list');


		$regimens = $this->Registro->Regimen->find('list');
		$pensiones = $this->Registro->Pension->find('list');

		$currentuser_organo = Credentials::get("__credentials.Registro.organo_id");
		$cu_data_organo = $this->Organo->findById($currentuser_organo);

		/*
		$this->set("orglist",$this->Organo->generatetreelist(
								array("lft >="=>$cu_data_organo["Organo"]["lft"],"rght <="=>$cu_data_organo["Organo"]["rght"]),null,null,"__"));
		*/
		$this->set(compact("regimens","espmedicas","pensiones","dependientes","areas",'organos', 'cargos', 'profesions', 'condicions', 'grupoOcupacionals', 'nivelOcupacionals', 'tipoPersonals', 'estadoCivils'));


		$direcciones = $this->Registro->Organo->find('list',array("conditions"=>array("tipo"=>1)));
		$redes = $this->Registro->Organo->find('list',array("conditions"=>array("tipo"=>2)));

		$new_redes = array("0" => "-- Seleccione --");
		foreach($redes as $int => $red){
			$new_redes[$int] = $red;
		}


		if( !$this->RequestHandler->isPost() ){
			$parents = $this->Organo->getpath($this->data["Registro"]["organo_id"]);
			foreach($parents as $item){
				if($item["Organo"]["tipo"]==2){
					$this->data["Registro"]["org2"] = $item["Organo"]["id"];
				}
				if($item["Organo"]["tipo"]==5){
					$this->data["Registro"]["org4"] = $item["Organo"]["id"];
				}
				if($item["Organo"]["tipo"]==4 || $item["Organo"]["tipo"]==3){
					$this->data["Registro"]["org3"] = $item["Organo"]["id"];
				}
			}
		}
		//var_dump($parents);

		$this->set("direcciones",$direcciones);
		$this->set("redes",$new_redes);

		$formaciones = array("PRIMARIA"=>"PRIMARIA","SECUNDARIA"=>"SECUNDARIA","TECNICO COMPLETO"=>"TECNICO COMPLETO",
					"TECNICO INCOMPLETO"=>"TECNICO INCOMPLETO","UNIVERSITARIO COMPLETO" =>"UNIVERSITARIO COMPLETO",
					"UNIVERSITARIO INCOMPLETO"=> "UNIVERSITARIO INCOMPLETO");
		$this->set("formaciones",$formaciones);
	}

	function delete($id = null) {
		$this->redirect(array('action'=>'index'));exit;

		if (!$id) {
			$this->_flash(__('Invalid id for registro', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Registro->delete($id)) {
			$this->_flash(__('Registro deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Registro was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}


	function add_deps(){
		App::import("Model","Dependiente");
		$this->Dependiente = new Dependiente();

		if (!empty($this->data)) {
			
			foreach($this->data["Dependiente"] as $i => $item){
				if(empty($item["ap_paterno"])) unset($this->data["Dependiente"][$i]);
			}
			
			//var_dump($this->data);exit;
			
			$this->Dependiente->create();
			if ($this->Dependiente->saveAll($this->data["Dependiente"])) {
				$this->_flash(__('Se guardaron datos de los dependientes.', true),"success");
				$this->redirect(array('action' => 'edit', $this->params['url']["registro_id"]));
			} else {
				$this->_flash(__('The registro could not be saved. Please, try again.', true));
			}
		}

	}

	function vacantes(){
		App::import("Model","Vacante");
		$this->Vacante = new Vacante();
		App::import("Model","Organo");
		$this->Organo = new Organo();

		$conditions = array("completado !="=>1);
		$cu_data_organo = $this->Organo->findById($this->params["data"]["Registro"]["organo_id"]);
		unset($conditions["Registro.organo_id"]);
		$conditions["Organo.lft >="] = $cu_data_organo["Organo"]["lft"];
		$conditions["Organo.rght <="] = $cu_data_organo["Organo"]["rght"];

		$this->set("vacantes",$this->Vacante->find("all",array("conditions"=>$conditions,"order"=>"Vacante.created DESC")));
	}

	function cubiertos(){
		App::import("Model","Vacante");
		$this->Vacante = new Vacante();
		App::import("Model","Organo");
		$this->Organo = new Organo();

		$conditions = array("completado"=>1);
		$cu_data_organo = $this->Organo->findById($this->params["data"]["Registro"]["organo_id"]);
		//$cu_data_organo = $this->Organo->findById(Credentials::get("__credentials.Registro.organo_id"));
		unset($conditions["Registro.organo_id"]);
		$conditions["Organo.lft >="] = $cu_data_organo["Organo"]["lft"];
		$conditions["Organo.rght <="] = $cu_data_organo["Organo"]["rght"];

		$this->set("vacantes",$this->Vacante->find("all",array("conditions"=>$conditions,"limit"=>1000,"order"=>"Vacante.fecha_reemplazo DESC")));
	}


	function delete_vacante($id = null){
		if (!$id) {
			$this->_flash(__('Invalid id for registro', true));
			$this->redirect(array('action'=>'vacantes'));
		}
		if ($this->Registro->delete($id)) {
			$this->_flash(__('Registro deleted', true));
			$this->redirect(array('action'=>'vacantes'));
		}
		$this->_flash(__('Registro was not deleted', true));
		$this->redirect(array('action' => 'vacantes'));
	}


	function dep_add(){
		App::import("Model","Dependiente");
		$this->Dependiente = new Dependiente();

		if (!empty($this->data)) {
			$this->Dependiente->create();
			if ($this->Dependiente->save($this->data)) {
				$this->_flash(__('Se guardaron datos de los dependientes.', true),"success");
				$this->redirect(array('action' => 'edit', $this->params['url']["registro_id"]));
			} else {
				$this->_flash(__('The registro could not be saved. Please, try again.', true));
			}
		}
	}


	function dep_edit($id = null){

		App::import("Model","Dependiente");
		$this->Dependiente = new Dependiente();

		if (!empty($this->data)) {
			$this->Dependiente->create();
			if ($this->Dependiente->save($this->data)) {
				$this->_flash(__('Se guardaron datos de los dependientes.', true),"success");
				$this->redirect(array('action' => 'edit', $this->params['url']["registro_id"]));//,"?"=>$this->params['url_filtered']
			} else {
				$this->_flash(__('The registro could not be saved. Please, try again.', true));
			}
		} else {
			$this->data = $this->Dependiente->read( null , $id );
		}
	}


	function dep_delete($id = null){
		App::import("Model","Dependiente");
		$this->Dependiente = new Dependiente();

		if (!$id) {
			$this->_flash(__('Invalid id for registro', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Dependiente->delete($id)) {
			$this->_flash(__('Registro deleted', true),"success");
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Registro was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}

	function desp_add(){
		App::import("Model","Desempeno");
		$this->Desempeno = new Desempeno();

		if (!empty($this->data)) {
			$this->Desempeno->create();
			if ($this->Desempeno->save($this->data)) {
				$this->_flash(__('Se guardaron los datos.', true),"success");
				$this->redirect(array('action' => 'edit', $this->params['url']["registro_id"]));
			} else {
				$this->_flash(__('The registro could not be saved. Please, try again.', true));
			}
		}
	}


	function desp_edit($id = null){

		App::import("Model","Desempeno");
		$this->Desempeno = new Desempeno();

		if (!empty($this->data)) {
			$this->Desempeno->create();
			if ($this->Desempeno->save($this->data)) {
				$this->_flash(__('Se guardaron los datos.', true),"success");
				$this->redirect(array('action' => 'edit', $this->params['url']["registro_id"]));//,"?"=>$this->params['url_filtered']
			} else {
				$this->_flash(__('The registro could not be saved. Please, try again.', true));
			}
		} else {
			$this->data = $this->Desempeno->read( null , $id );
		}
	}


}
