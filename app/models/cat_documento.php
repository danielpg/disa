<?php
class CatDocumento extends AppModel {
	var $displayField = 'nombre';
	var $name = 'CatDocumento';
	var $useTable = 'cat_documentos';

	var $order = "CatDocumento.nombre ASC";

}
?>
