<?php
class TipoMovimiento extends AppModel {

	var $name = 'TipoMovimiento';
	var $useTable = "tipo_movimientos";
	var $displayField = 'nombre';

	var $order = "TipoMovimiento.nombre ASC";


}
?>
