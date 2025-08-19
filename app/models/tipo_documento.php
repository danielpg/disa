<?php
class TipoDocumento extends AppModel {

	var $name = 'TipoDocumento';
	var $useTable = "tipo_documentos";
	var $displayField = 'nombre';

	var $order = "TipoDocumento.nombre ASC";


	var $belongsTo = array(
		'CatDocumento' => array(
			'className' => 'CatDocumento',
			'foreignKey' => 'cat_documento_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		));

}
?>
