<?php
class NivelOcupacionalsController extends AppController {

	var $name = 'NivelOcupacionals';


	function beforeFilter(){
		parent::beforeFilter();
		
		$this->set('title_for_layout', 'Nivel Ocupacional'); 
	}



	function index() {
		$this->NivelOcupacional->recursive = 0;
		$this->set('nivelOcupacionals', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid nivel ocupacional', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('nivelOcupacional', $this->NivelOcupacional->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->NivelOcupacional->create();
			if ($this->NivelOcupacional->save($this->data)) {
				$this->_flash(__('The nivel ocupacional has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The nivel ocupacional could not be saved. Please, try again.', true));
			}
		}
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid nivel ocupacional', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->NivelOcupacional->save($this->data)) {
				$this->_flash(__('The nivel ocupacional has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The nivel ocupacional could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->NivelOcupacional->read(null, $id);
		}
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for nivel ocupacional', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->NivelOcupacional->delete($id)) {
			$this->_flash(__('Nivel ocupacional deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Nivel ocupacional was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
