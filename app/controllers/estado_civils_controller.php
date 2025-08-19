<?php
class EstadoCivilsController extends AppController {

	var $name = 'EstadoCivils';


	function beforeFilter(){
		parent::beforeFilter();
		
		$this->set('title_for_layout', 'Estado Civil'); 
	}



	function index() {
		$this->EstadoCivil->recursive = 0;
		$this->set('estadoCivils', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid estado civil', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('estadoCivil', $this->EstadoCivil->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->EstadoCivil->create();
			if ($this->EstadoCivil->save($this->data)) {
				$this->_flash(__('The estado civil has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The estado civil could not be saved. Please, try again.', true));
			}
		}
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid estado civil', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->EstadoCivil->save($this->data)) {
				$this->_flash(__('The estado civil has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The estado civil could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->EstadoCivil->read(null, $id);
		}
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for estado civil', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->EstadoCivil->delete($id)) {
			$this->_flash(__('Estado civil deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Estado civil was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
