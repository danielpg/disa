<?php
class CatDocumentosController extends AppController {

	var $name = 'CatDocumentos';

	
	function beforeFilter(){
		parent::beforeFilter();	
		$this->set("title_for_layout","Legajo de Documentos");	
	}

	function index() {
		$this->CatDocumento->recursive = 0;
		$this->set('catDocumentos', $this->paginate());
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid cat documento', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('catDocumento', $this->CatDocumento->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->CatDocumento->create();
			if ($this->CatDocumento->save($this->data)) {
				$this->_flash(__('The cat documento has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The cat documento could not be saved. Please, try again.', true));
			}
		}
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid cat documento', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->CatDocumento->save($this->data)) {
				$this->_flash(__('The cat documento has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The cat documento could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->CatDocumento->read(null, $id);
		}
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for cat documento', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->CatDocumento->delete($id)) {
			$this->_flash(__('Cat documento deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Cat documento was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
