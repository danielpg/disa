<?php
class TipoPersonalsController extends AppController {

	var $name = 'TipoPersonals';

	function beforeFilter(){
		parent::beforeFilter();
		
		$this->set('title_for_layout', 'Tipo Personal'); 
	}



	function index() {
		$this->TipoPersonal->recursive = 0;
		$this->set('tipoPersonals', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid tipo personal', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('tipoPersonal', $this->TipoPersonal->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->TipoPersonal->create();
			if ($this->TipoPersonal->save($this->data)) {
				$this->_flash(__('The tipo personal has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The tipo personal could not be saved. Please, try again.', true));
			}
		}
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid tipo personal', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->TipoPersonal->save($this->data)) {
				$this->_flash(__('The tipo personal has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The tipo personal could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->TipoPersonal->read(null, $id);
		}
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for tipo personal', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->TipoPersonal->delete($id)) {
			$this->_flash(__('Tipo personal deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Tipo personal was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
