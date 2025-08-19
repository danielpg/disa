<?php
class TipoMovimientosController extends AppController {

	var $name = 'TipoMovimientos';
	//var $uses = array("TipoMovimiento");

	function index() {
		$this->TipoMovimiento->recursive = 0;
		$this->set('tipoMovimientos', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid tipo documento', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('tipoMovimiento', $this->TipoMovimiento->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->TipoMovimiento->create();
			if ($this->TipoMovimiento->save($this->data)) {
				$this->_flash(__('The tipo documento has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The tipo documento could not be saved. Please, try again.', true));
			}
		}

		//$this->set("catMovimientos",$this->TipoMovimiento->CatMovimiento->find('list'));
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid tipo documento', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->TipoMovimiento->save($this->data)) {
				$this->_flash(__('The tipo documento has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The tipo documento could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->TipoMovimiento->read(null, $id);
		}
	
		//$this->set("catMovimientos",$this->TipoMovimiento->CatMovimiento->find('list'));
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for tipo documento', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->TipoMovimiento->delete($id)) {
			$this->_flash(__('Tipo documento deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Tipo documento was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
