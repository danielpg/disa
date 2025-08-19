<?php
class MovimientosController extends AppController {

	var $name = 'Movimientos';

	function index() {
		$this->Movimiento->recursive = 0;

		$conditions = array();
		if(isset($this->params['url']["registro_id"])){
			$conditions ["registro_id"] = $this->params['url']["registro_id"];
			$this->paginate["limit"] = 100;
		}	

		if(isset($this->params['url']["ajax"])){
			$this->layout = false;
		}	

		$this->set('movimientos', $this->paginate($this->Movimiento,$conditions));

		$this->set("tipo_desplazamientos",array(""=>"",0 => "-",1 =>"DESIGNADO" , 2 => "COMISIONADO", 3 => "DESTACADO",
												4 =>"ENCARGADO",5=>"PERMUTA",6 => "REASIGNACION"));
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid movimiento', true));
			$this->redirect(array('action' => 'index',"?"=>$this->params["url_filtered"]));
		}
		$this->set('movimiento', $this->Movimiento->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {


			$this->Movimiento->create();
			if ($this->Movimiento->save($this->data)) {
				$this->_flash(__('The movimiento has been saved', true));
				$this->redirect(array('controller'=>"registros",'action' => 'index'));
				//$this->redirect(array('action' => 'index',"?"=>$this->params["url_filtered"]));
			} else {
				$this->_flash(__('The movimiento could not be saved. Please, try again.', true));
			}
		}

		$direcciones = $this->Registro->Organo->find('list',array("conditions"=>array("tipo"=>ET_MAX)));
		$direcciones = array_merge(array(0 => "-- Selecccione --"),$direcciones);
		$tredes = $this->Registro->Organo->find('list',array("conditions"=>array("tipo"=>ET_RED)));
		$redes = array(0 => "-- Seleccione --");
		foreach($tredes as $i => $tmp){
			$redes[$i] = $tmp;
		}


		$organos = $this->Movimiento->Organo->generatetreelist();
		$cargos = $this->Movimiento->Cargo->find('list');
		$condicions = $this->Movimiento->Condicion->find('list');
		$tipoPersonals = $this->Movimiento->TipoPersonal->find('list');
		$tipo_movimientos = $this->Movimiento->TipoMovimiento->find('list');
		$this->set(compact('organos', 'cargos', 'direcciones','redes','condicions', 'tipoPersonals',"tipo_movimientos"));

		$this->set("tipo_desplazamientos",array(1 =>"DESIGNADO" , 2 => "COMISIONADO", 3 => "DESTACADO",4 =>"ENCARGADO",5=>"PERMUTA",6 => "REASIGNACION"));	

	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid movimiento', true));
			$this->redirect(array('action' => 'index',"?"=>$this->params["url_filtered"]));
		}
		if (!empty($this->data)) {
			if ($this->Movimiento->save($this->data)) {
				$this->_flash(__('The movimiento has been saved', true));
				$this->redirect(array('controller'=>"registros",'action' => 'index'));
				//$this->redirect(array('action' => 'index',"?"=>$this->params["url_filtered"]));
			} else {
				$this->_flash(__('The movimiento could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Movimiento->read(null, $id);
		}
		$organos = $this->Movimiento->Organo->generatetreelist();
		$cargos = $this->Movimiento->Cargo->find('list');
		$condicions = $this->Movimiento->Condicion->find('list');
		$tipoPersonals = $this->Movimiento->TipoPersonal->find('list');
		$tipo_movimientos = $this->Movimiento->TipoMovimiento->find('list');
		$this->set(compact('organos', 'cargos', 'condicions', 'tipoPersonals',"tipo_movimientos"));
		$this->set("tipo_desplazamientos",array(1 =>"DESIGNADO" , 2 => "COMISIONADO", 3 => "DESTACADO",4 =>"ENCARGADO",5=>"PERMUTA",6 => "REASIGNACION"));	
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for movimiento', true));
			//$this->redirect(array('action'=>'index',"?"=>$this->params["url_filtered"]));
			$this->redirect(array('controller'=>"registros",'action' => 'index'));
		}
		if ($this->Movimiento->delete($id)) {
			$this->_flash(__('Movimiento deleted', true));
			//$this->redirect(array('action'=>'index',"?"=>$this->params["url_filtered"]));
			$this->redirect(array('controller'=>"registros",'action' => 'index'));
		}
		$this->_flash(__('Movimiento was not deleted', true));
		//$this->redirect(array('action' => 'index',"?"=>$this->params["url_filtered"]));
		$this->redirect(array('controller'=>"registros",'action' => 'index'));
	}
}
