<?php
class CamposController extends AppController {

	var $name = 'Campos';

	function index() {
		$this->Campo->recursive = 0;
		$this->set('campos', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid campo', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('campo', $this->Campo->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->Campo->create();
			if ($this->Campo->save($this->data)) {
				$this->_flash(__('The campo has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The campo could not be saved. Please, try again.', true));
			}
		}
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid campo', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Campo->save($this->data)) {
				$this->_flash(__('The campo has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The campo could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Campo->read(null, $id);
		}
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for campo', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Campo->delete($id)) {
			$this->_flash(__('Campo deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Campo was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
