<?php
class AreasController extends AppController {

	var $name = 'Areas';

	function index() {
		$this->Area->recursive = 0;
		$this->set('areas', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid Area', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('area', $this->Area->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->Area->create();
			if ($this->Area->save($this->data)) {
				$this->_flash(__('The Area has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The Area could not be saved. Please, try again.', true));
			}
		}

		$TipoDocumento = $this->Area->Organo->generatetreelist();
		$this->set('organos',$TipoDocumento);

	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid Area', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->Area->save($this->data)) {
				$this->_flash(__('The Area has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The Area could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Area->read(null, $id);
		}

		$TipoDocumento = $this->Area->Organo->generatetreelist();
		$this->set('organos',$TipoDocumento);
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for Area', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Area->delete($id)) {
			$this->_flash(__('Area deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Area was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
