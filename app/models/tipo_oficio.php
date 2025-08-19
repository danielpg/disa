<?php
class TipoOficio extends AppModel {

	var $name = 'TipoOficio';
	var $useTable = "tipo_oficios";
	var $displayField = 'nombre';

	var $order = "TipoOficio.nombre ASC";

}
?>
