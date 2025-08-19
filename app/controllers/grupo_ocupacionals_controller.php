<?php
class GrupoOcupacionalsController extends AppController {

	var $name = 'GrupoOcupacionals';
	var $uses = array("GrupoOcupacional");

	function beforeFilter(){
		parent::beforeFilter();
		
		$this->set('title_for_layout', 'Grupos Ocupacionales'); 
	}



	function index() {
		$this->GrupoOcupacional->recursive = 0;
		$this->set('grupoOcupacionals', array());//$this->paginate()

		$this->set("orglist",$this->GrupoOcupacional->generatetreelist(null,null,null,"__"));


	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid grupo ocupacional', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('grupoOcupacional', $this->GrupoOcupacional->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->GrupoOcupacional->create();
			if ($this->GrupoOcupacional->save($this->data)) {
				$this->_flash(__('The grupo ocupacional has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The grupo ocupacional could not be saved. Please, try again.', true));
			}
		}

		$this->set("orglist",$this->GrupoOcupacional->generatetreelist());
	}

	function recovery(){
		$this->GrupoOcupacional->recover('parent');
		die("Recovery Done.");
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid grupo ocupacional', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->GrupoOcupacional->save($this->data)) {
				$this->_flash(__('The grupo ocupacional has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The grupo ocupacional could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->GrupoOcupacional->read(null, $id);
		}

		$this->set("orglist",$this->GrupoOcupacional->generatetreelist());
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for grupo ocupacional', true));
			$this->redirect(array('action'=>'index'));
		}

		$childrens = $this->GrupoOcupacional->children();
		if(!empty($childrens)){
			$this->_flash(__('No se pudo eliminar grupo ocupacional', true),"error");
			$this->redirect(array('action' => 'index'));	
		}

		if ($this->GrupoOcupacional->delete($id)) {
			$this->_flash(__('Grupo ocupacional deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Grupo ocupacional was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
