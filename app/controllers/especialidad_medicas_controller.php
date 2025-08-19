<?php
class EspecialidadMedicasController extends AppController {

	var $name = 'EspecialidadMedicas';

	function index() {
		$this->EspecialidadMedica->recursive = 0;
		$this->set('especialidadMedicas', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid tipo documento', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('especialidadMedica', $this->EspecialidadMedica->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->EspecialidadMedica->create();
			if ($this->EspecialidadMedica->save($this->data)) {
				$this->_flash(__('The tipo documento has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The tipo documento could not be saved. Please, try again.', true));
			}
		}

	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid tipo documento', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->EspecialidadMedica->save($this->data)) {
				$this->_flash(__('The tipo documento has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The tipo documento could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->EspecialidadMedica->read(null, $id);
		}

	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for tipo documento', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->EspecialidadMedica->delete($id)) {
			$this->_flash(__('Tipo documento deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Tipo documento was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
