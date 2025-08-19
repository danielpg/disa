<?php
class CapacitacionsController extends AppController {
	var $use = array("Capacitacion");
	var $name = 'Capacitacions';


	function beforeFilter(){
		App::import("Model","Registro");
		$this->Registro = new Registro();	

		App::import("Model","TipoCapacitacion");
		$this->TipoCapacitacion = new TipoCapacitacion();	

		parent::beforeFilter();
		
		$this->set('title_for_layout', 'Capacitaciones'); 
	}



/*
$this->params['form'] 
$this->params['pass']
$this->params['url']
$this->params['named']*/

	function index() {
		//
		if($this->params["isAjax"])$this->layout = false;
		$conditions = array();
		if(isset($this->params['url']["registro_id"])){
			$conditions ["registro_id"] = $this->params['url']["registro_id"];
			$this->paginate["limit"] = 100;
		}	

		$this->Capacitacion->recursive = 0;
		$this->set('Capacitacions', $this->paginate($this->Capacitacion,$conditions));
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid grupo ocupacional', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('Capacitacion', $this->Capacitacion->read(null, $id));
	}

	function add() {

		if (!empty($this->data)) {
			$this->Capacitacion->create();
			if ($this->Capacitacion->save($this->data)) {
				$this->_flash(__('The grupo ocupacional has been saved', true));
				$this->redirect(array('action' => 'index',"?"=>$this->params["url_filtered"]));
			} else {
				$this->_flash(__('The grupo ocupacional could not be saved. Please, try again.', true));
			}
		}

		$tipo_capacitacions = $this->TipoCapacitacion->find('list');
		$area_capacitacions = $this->Capacitacion->AreaCapacitacion->find('list');
/*
		if(isset($this->params['url']["registro_id"])){
			//$opt = array();		
			//$opt = array("type"=>"hidden","value" => $this->params['url']["registro_id"]);
			//$reg = ClassRegistry::getObject("controller")->Registro->findBasic($this->params['url']["registro_id"]);
			$reg = $this->Registro->findBasic($this->params['url']["registro_id"]);
			//$opt = array("type"=>"select","options" => array($reg["Registro"]["id"] => $reg["Registro"]["fullname"]));	
			$registros = array($reg["Registro"]["id"] => $reg["Registro"]["fullname"]);			
		} else {
			$registros = $this->Registro->find('list');
		}*/
		//var_dump($registros);
		//$this->set('registros',$registros);
		$this->set('tipo_capacitacions',$tipo_capacitacions);
		$this->set('area_capacitacions',$area_capacitacions);

	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid grupo ocupacional', true));
			$this->redirect(array('action' => 'index',"?"=>$this->params["url_filtered"]));
		}
		if (!empty($this->data)) {
			if ($this->Capacitacion->save($this->data)) {
				$this->_flash(__('The grupo ocupacional has been saved', true));
				$this->redirect(array('action' => 'index',"?"=>$this->params["url_filtered"]));
			} else {
				$this->_flash(__('The grupo ocupacional could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Capacitacion->read(null, $id);
		}
/*
		if(isset($this->params['url']["registro_id"])){
			$reg = $this->Registro->findBasic($this->params['url']["registro_id"]);
			$registros = array($reg["Registro"]["id"] => $reg["Registro"]["fullname"]);			
		} else {
			$registros = $this->Registro->find('list');
		}
*/
		$tipo_capacitacions = $this->TipoCapacitacion->find('list');
		$area_capacitacions = $this->Capacitacion->AreaCapacitacion->find('list');

		//$this->set('registros',$registros);
		$this->set('tipo_capacitacions',$tipo_capacitacions);
		$this->set('area_capacitacions',$area_capacitacions);
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for grupo ocupacional', true));
			$this->redirect(array('action'=>'index',"?"=>$this->params["url_filtered"]));
		}
		if ($this->Capacitacion->delete($id)) {
			$this->_flash(__('Grupo ocupacional deleted', true));
			$this->redirect(array('action'=>'index',"?"=>$this->params["url_filtered"]));
		}
		$this->_flash(__('Grupo ocupacional was not deleted', true));
		$this->redirect(array('action' => 'index',"?"=>$this->params["url_filtered"]));
	}
}
