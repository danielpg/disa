<?php
class TipoDocumentosController extends AppController {

	var $name = 'TipoDocumentos';
    var $helpers = array('Form', 'Alaxos.AlaxosForm', 'Alaxos.AlaxosHtml');
    var $components = array('Alaxos.AlaxosFilter');
    var $paginate = array(   'limit' => 50    );

	function index() {
		$this->TipoDocumento->recursive = 0;
 		$this->AlaxosFilter->set_auto_append_wildcard_characters(true);
		$conditions = $this->AlaxosFilter->get_filter();

		$this->set('tipoDocumentos', $this->paginate( $this->TipoDocumento,$conditions ));

		$this->set("cats",$this->TipoDocumento->CatDocumento->find('list'));
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid tipo documento', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('tipoDocumento', $this->TipoDocumento->read(null, $id));
	}

	function add() {
		if (!empty($this->data)) {
			$this->TipoDocumento->create();
			if ($this->TipoDocumento->save($this->data)) {
				$this->_flash(__('The tipo documento has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The tipo documento could not be saved. Please, try again.', true));
			}
		}

		$this->set("catDocumentos",$this->TipoDocumento->CatDocumento->find('list'));
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid tipo documento', true));
			$this->redirect(array('action' => 'index'));
		}
		if (!empty($this->data)) {
			if ($this->TipoDocumento->save($this->data)) {
				$this->_flash(__('The tipo documento has been saved', true));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->_flash(__('The tipo documento could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->TipoDocumento->read(null, $id);
		}
	
		$this->set("catDocumentos",$this->TipoDocumento->CatDocumento->find('list'));
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for tipo documento', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->TipoDocumento->delete($id)) {
			$this->_flash(__('Tipo documento deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Tipo documento was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
