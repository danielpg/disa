<?php



class ReportsController extends AppController {

	var $name = 'Reports';
	var $uses = array();
    var $helpers = array('Form', 'Alaxos.AlaxosForm', 'Alaxos.AlaxosHtml');
    var $components = array('Alaxos.AlaxosFilter');

	function index() {
		//$this->Role->recursive = 0;
		//$this->set('roles', $this->paginate());
	}

	function report1(){
		//Plantilla de reporte: Celebración Día de la Madre-Padre
		$sql = "SELECT r.nro_ficha, r.nombres, r.apellido_materno, r.apellido_paterno, r.grupo_ocupacional_id, r.cargo_id  
				FROM registros r  
				LEFT JOIN dependientes d ON r.id = d.registro_id AND d.relacion = 'HIJO(A)'   
				WHERE r.tipo_personal_id = 1  
				";

		$this->set("report_title","Celebración Día de la Madre-Padre");
	}

	function report2(){
		App::import("Model","Registro");
		$this->Registro = new Registro();
		//Plantilla de reporte: Celebración Navidad
		$sql = "SELECT r.nro_ficha, r.nombres, r.apellido_materno, r.apellido_paterno, r.grupo_ocupacional_id, r.cargo_id,
				d.nombres as dep_nombres ,d.ap_paterno, d.ap_materno, d.sexo as dep_sexo
				FROM registros r  
				LEFT JOIN dependientes d ON r.id = d.registro_id AND d.relacion = 'HIJO(A)'   
				WHERE r.tipo_personal_id = 1 AND d.fecha_nac > '".date("Y-m-d",strtotime("-14 years"))."'
				";
		//echo "xxxxxxxxx";exit;
		$this->set("report_title","Celebración Navidad");
	}


	function report3(){
		//Plantilla de reporte: Personal Cese por Límite de edad
		$sql = "";
		$this->set("report_title","Personal Cese por Límite de edad");
	}

	function report4(){
		//Plantilla de reporte: Personal y derecho habiente - discapacidad / sobreviviente
		$sql = "";
		$this->set("report_title","Personal y derecho habiente - discapacidad / sobreviviente");
	}

	function report5(){
		//Listado de Personal con Falta de Documento Obligatorio
		$sql = "SELECT r.nro_ficha, r.nombres, r.apellido_materno, r.apellido_paterno, r.grupo_ocupacional_id, r.cargo_id  
				FROM registros r  
				LEFT JOIN documentos d ON r.id = d.registro_id AND d.relacion = 'HIJO(A)'   
				WHERE r.tipo_personal_id = 1  
				";
		$this->set("report_title","Personal con Falta de Documento Obligatorio");
	}

	function report6(){
		//Litado de trabajadores con DH Sobreviviente
		$sql = "";
		$this->set("report_title","Trabajadores con DH Sobreviviente");
	}

	function report7(){
		//Listado de Personal por Condición Laboral
		$sql = "SELECT r.nro_ficha, r.nombres, r.apellido_materno, r.apellido_paterno, r.grupo_ocupacional_id, r.cargo_id  
				FROM registros r  
				LEFT JOIN documentos d ON r.id = d.registro_id AND d.relacion = 'HIJO(A)'   
				WHERE r.tipo_personal_id = 1  
				";
		$this->set("report_title","Personal por Condición Laboral");
	}

	function report8(){
		//Litado de Personal Destacado
		$sql = "SELECT r.nro_ficha, r.nombres, r.apellido_materno, r.apellido_paterno, r.grupo_ocupacional_id, r.cargo_id  
				FROM registros r  
				LEFT JOIN documentos d ON r.id = d.registro_id AND d.relacion = 'HIJO(A)'   
				WHERE r.tipo_personal_id = 1  
				";
		$this->set("report_title","Personal Destacado");
	}

	function report9(){
		//Litado de Funcionarios
		$sql = "SELECT r.nro_ficha, r.nombres, r.apellido_materno, r.apellido_paterno, r.grupo_ocupacional_id, r.cargo_id  
				FROM registros r  
				LEFT JOIN documentos d ON r.id = d.registro_id AND d.relacion = 'HIJO(A)'   
				WHERE r.tipo_personal_id = 1  
				";
		$this->set("report_title","Funcionarios");
	}

	function report10(){
		//Lista de Personal Sancionado
		$sql = "SELECT r.nro_ficha, r.nombres, r.apellido_materno, r.apellido_paterno, r.grupo_ocupacional_id, r.cargo_id  
				FROM registros r  
				LEFT JOIN documentos d ON r.id = d.registro_id AND d.relacion = 'HIJO(A)'   
				WHERE r.tipo_personal_id = 1  
				";
		$this->set("report_title","Personal Sancionado");
	}

	function report11(){
		//Lista de Personal con Licencia (sin/con) gose de haber
		$sql = "";
		$this->set("report_title","Personal con Licencia (sin/con) gose de haber");
	}

	function report12(){
		//Listado de Personal con subsidio familiar
		$sql = "";
		$this->set("report_title","Personal con subsidio familiar");
	}

	function report13(){
		//Listado de Personal según quinqueño
		$sql = "";
		$this->set("report_title","Personal según quinqueño");
	}

	function report14(){
		//Lista de Personal Comisionado
		$sql = "";
		$this->set("report_title","Personal Comisionado");
	}

	function view($id = null) {
		if (!$id) {
			$this->_flash(__('Invalid role', true));
			$this->redirect(array('action' => 'index'));
		}
		$this->set('role', $this->Role->read(null, $id));
	}

	function delete($id = null) {
		$this->redirect(array('action' => 'index'));exit;if (!$id) {
			$this->_flash(__('Invalid id for role', true));
			$this->redirect(array('action'=>'index'));
		}
		if ($this->Role->delete($id)) {
			$this->_flash(__('Role deleted', true));
			$this->redirect(array('action'=>'index'));
		}
		$this->_flash(__('Role was not deleted', true));
		$this->redirect(array('action' => 'index'));
	}
}
