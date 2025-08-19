<?php
class ProfesionsController extends AppController {
	var $use = array("Profesion");
	var $name = 'Profesions';


	function beforeFilter(){
		parent::beforeFilter();
		
		$this->set('title_for_layout', 'Profesiones'); 
	}



	function index() {
		$this->Profesion->recursive = 0;
		$this->set('Profesions', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid Profesion', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('Profesion', $this->Profesion->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->Profesion->create();
			if ($this->Profesion->save($this->data)) {
				$this->_flash(__('The Profesion has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The Profesion could not be saved. Please, try again.', true));
			}
		}
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid Profesion', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Profesion->save($this->data)) {
				$this->_flash(__('The Profesion has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The Profesion could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Profesion->read(null, $id);
		}
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for Profesion', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Profesion->delete($id)) {
			$this->_flash(__('Profesion deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Profesion was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
