<?php
class CondicionsController extends AppController {
	var $use = array("Condicion");
	var $name = 'Condicions';

	function beforeFilter(){
		parent::beforeFilter();	
		$this->set("title_for_layout","Condiciones Laborales");	
	}

	function index() {
		$this->Condicion->recursive = 0;
		$this->set('Condicions', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid grupo ocupacional', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('Condicion', $this->Condicion->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->Condicion->create();
			if ($this->Condicion->save($this->data)) {
				$this->_flash(__('The grupo ocupacional has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The grupo ocupacional could not be saved. Please, try again.', true));
			}
		}
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid grupo ocupacional', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Condicion->save($this->data)) {
				$this->_flash(__('The grupo ocupacional has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The grupo ocupacional could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Condicion->read(null, $id);
		}
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for grupo ocupacional', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Condicion->delete($id)) {
			$this->_flash(__('Grupo ocupacional deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Grupo ocupacional was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
