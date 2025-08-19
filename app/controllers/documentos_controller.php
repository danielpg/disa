<?php
class DocumentosController extends AppController {

	var $name = 'Documentos';

    var $helpers = array('Form', 'Alaxos.AlaxosForm', 'Alaxos.AlaxosHtml');
    var $components = array('Alaxos.AlaxosFilter');


	function beforeFilter(){
		App::import("Model","Registro");
		$this->Registro = new Registro();	

		parent::beforeFilter();
		
		//$this->set('title_for_layout', 'Capacitaciones'); 
	}


	function index() {

		$this->AlaxosFilter->set_auto_append_wildcard_characters(true);
		$conditions = $this->AlaxosFilter->get_filter();

		$cat_docs = $this->Documento->CatDocumento->find("list");


		if($this->params["isAjax"])$this->layout = false;
		if(isset($this->params['url']["registro_id"])){
			$conditions ["registro_id"] = $this->params['url']["registro_id"];
			$this->paginate["limit"] = 100;
		}	

		//$docs = $this->paginate($this->Documento,$conditions);
		$cc_obligatorios = array();

		if(isset($this->params['url']["registro_id"])){
			App::import("Model","TipoDocumento");
			$this->TipoDocumento = new TipoDocumento();

			$docs_obligatorios = $this->TipoDocumento->find("list",array("conditions"=>array("obligatorio"=>"1")));
			//var_dump($docs_obligatorios);
			foreach($docs as $item){
				if(isset($docs_obligatorios[$item["Documento"]["tipo_documento_id"]])){
					unset($docs_obligatorios[$item["Documento"]["tipo_documento_id"]]);
				}
			}
			//var_dump($docs_obligatorios);
			if(!empty($docs_obligatorios)){
				$cc_obligatorios = $this->TipoDocumento->find("list",array("conditions"=>array("id"=>array_keys($docs_obligatorios))));
			}
		
		}	

		//var_dump("xxxxxxxxxxxxxxxxxxxxxxxxxx",$conditions);

		$this->Documento->recursive = 1;
		//$this->set('documentos', $docs);
		$this->set('cat_docs', $cat_docs);
		$this->set('cc_obligatorios', $cc_obligatorios);

		$this->set('documentos', $this->paginate($this->Documento,$conditions));
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid documento', true));
			$this->redirect(array('action' => 'index',"?"=>$this->params['url_filtered']));
		}
		$this->set('documento', $this->Documento->read(null, $id));
	}

	function add() {

		if (!empty($this->data)) {
			$this->Documento->create();
			if ($this->Documento->save($this->data)) {
				$this->_flash(__('The documento has been saved', true));
				$this->redirect(array('action' => 'index',"?"=>$this->params['url_filtered']));
			} else {
				$this->_flash(__('The documento could not be saved. Please, try again.', true));
			}
		}

		/*
		if(isset($this->params['url']["registro_id"])){
			$reg = $this->Registro->findBasic($this->params['url']["registro_id"]);
			$registros = array($reg["Registro"]["id"] => $reg["Registro"]["fullname"]);			
		} else {
			$registros = $this->Registro->find('list');
		}*/

		$TipoDocumento = $this->Documento->TipoDocumento->find('list');
		$CatDocumento = $this->Documento->CatDocumento->find('list');
		$TipoOficio = $this->Documento->TipoOficio->find('list');

		$this->set('tipoDocumentos',$TipoDocumento);
		$this->set('catDocumentos',$CatDocumento);
		$this->set('tipoOficios',$TipoOficio);
	
	}

	function edit($id = null) {
		if (!$id && empty($this->data)) {
			$this->_flash(__('Invalid documento', true));
			$this->redirect(array('action' => 'index',"?"=>$this->params['url_filtered']));
		}
		if (!empty($this->data)) {
			if ($this->Documento->save($this->data)) {
				$this->_flash(__('The documento has been saved', true));
				$this->redirect(array('action' => 'index',"?"=>$this->params['url_filtered']));
			} else {
				$this->_flash(__('The documento could not be saved. Please, try again.', true));
			}
		}
		if (empty($this->data)) {
			$this->data = $this->Documento->read(null, $id);
		}

		/*
		if(isset($this->params['url']["registro_id"])){
			$reg = $this->Registro->findBasic($this->params['url']["registro_id"]);
			$registros = array($reg["Registro"]["id"] => $reg["Registro"]["fullname"]);			
		} else {
			$registros = $this->Registro->find('list');
		}*/

		$TipoDocumento = $this->Documento->TipoDocumento->find('list');
		$CatDocumento = $this->Documento->CatDocumento->find('list');
		$TipoOficio = $this->Documento->TipoOficio->find('list');
		//$this->set('registros',$registros);
		$this->set('tipoDocumentos',$TipoDocumento);
		$this->set('catDocumentos',$CatDocumento);
		$this->set('tipoOficios',$TipoOficio);
	}

	function delete($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid id for documento', true));
			$this->redirect(array('action'=>'index',"?"=>$this->params['url_filtered']));
		}
		if ($this->Documento->delete($id)) {
			$this->_flash(__('Documento deleted', true));
			$this->redirect(array('action'=>'index',"?"=>$this->params['url_filtered']));
		}
		$this->set('registros',$registros);
		$this->_flash(__('Documento was not deleted', true));
		$this->redirect(array('action' => 'index',"?"=>$this->params['url_filtered']));
	}
}
