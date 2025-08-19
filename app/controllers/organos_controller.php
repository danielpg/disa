<?php
class OrganosController extends AppController {

	var $name = 'Organos';

	function beforeFilter(){
		parent::beforeFilter();
		
		$this->set('title_for_layout', 'Entidades'); 
	}


	function recovery(){
		$this->Organo->recover('parent');
		die("Recovery Done.");
	}

	function index() {
		//$this->Organo->recover('parent');

		$this->Organo->recursive = 1;
		//$this->set('organos', $this->paginate());

		$inactivos = $this->Organo->find("list",array("conditions"=>array("Organo.estado !="=>1)));

		$currentuser_organo = Credentials::get("__credentials.Registro.organo_id");
		$cu_data_organo = $this->Organo->findById($currentuser_organo);
		$this->set("orglist",$this->Organo->generatetreelist(
								array("lft >="=>$cu_data_organo["Organo"]["lft"],"rght <="=>$cu_data_organo["Organo"]["rght"]),null,null,"__"));

		$this->set('inactivos', $inactivos);
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid organo', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('organo', $this->Organo->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->Organo->create();
			if ($this->Organo->save($this->data)) {
				$this->_flash(__('The organo has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The organo could not be saved. Please, try again.', true));
			}
		}
		$currentuser_organo = Credentials::get("__credentials.Registro.organo_id");
		$cu_data_organo = $this->Organo->findById($currentuser_organo);

		$this->set("orglist",$this->Organo->generatetreelist(
								array("lft >="=>$cu_data_organo["Organo"]["lft"],"rght <="=>$cu_data_organo["Organo"]["rght"]),null,null,"__"));
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid organo', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Organo->save($this->data)) {
				$this->_flash(__('The organo has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The organo could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Organo->read(null, $id);
		}

		$currentuser_organo = Credentials::get("__credentials.Registro.organo_id");
		$cu_data_organo = $this->Organo->findById($currentuser_organo);

		$this->set("orglist",$this->Organo->generatetreelist(
								array("lft >="=>$cu_data_organo["Organo"]["lft"],"rght <="=>$cu_data_organo["Organo"]["rght"]),null,null,"__"));
	}

	function delete($id = null) {
		Configure::write("debug",0);
		if (!$id) {
			$this->_flash(__('Invalid id for organo', true));
			$this->redirect(array('action'=>'index'));
		}

		$childrens = $this->Organo->children();
		if(!empty($childrens)){
			$this->_flash(__('No se pudo eliminar Organo', true),"error");
			$this->redirect(array('action' => 'index'));	
		}

		if ($this->Organo->delete($id)) {
			$this->_flash(__('Organo deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Organo was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}


}




