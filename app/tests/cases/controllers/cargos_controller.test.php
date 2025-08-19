<?php
/* Cargos Test cases generated on: 2013-01-08 00:42:07 : 1357623727*/
App::import('Controller', 'Cargos');

class TestCargosController extends CargosController {
	var $autoRender = false;

	function redirect($url, $status = null, $exit = true) {
		$this->redirectUrl = $url;
	}
}

class CargosControllerTestCase extends CakeTestCase {
	var $fixtures = array('app.cargo');

	function startTest() {
		$this->Cargos =& new TestCargosController();
		$this->Cargos->constructClasses();
	}

	function endTest() {
		unset($this->Cargos);
		ClassRegistry::flush();
	}

	function testIndex() {

	}

	function testView() {

	}

	function testAdd() {

	}

	function testEdit() {

	}

	function testDelete() {

	}

}
