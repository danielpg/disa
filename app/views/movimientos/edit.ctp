
<div class="movimientos form">
<?php  $this->Form->create('Movimiento');?>
<form enctype="multipart/form-data" method="post">
	<fieldset>
		<legend><?php __('Editar Movimiento'); ?></legend>
	<?php
		echo $this->Form->input('id');

		//echo $this->Form->input('registro_id',array("options"=>ClassRegistry::getObject("controller")->Registro->find("list",array("conditions"=>array("Registro.id"=>$this->data["Capacitacion"]["registro_id"])))));
	
		$item = ClassRegistry::getObject("controller")->Registro->findBasic($this->data["Movimiento"]["registro_id"]);
		echo "<div class='topnombre'>NOMBRE: ".$item["Registro"]["apellido_paterno"]." ".$item["Registro"]["apellido_materno"].", ".$item["Registro"]["nombres"];
		echo "<br>DNI: ".$item["Registro"]["dni"]."</div>";
		echo $this->Form->input('registro_id',array("type"=>"hidden","id"=>"FormRegistroId"));		

		echo $this->Form->input('inicial_organo_id',array("label"=>"Entidad Origen:","options"=>$organos));


		echo $this->Form->input('hacia_entidad');

		echo $this->Form->input('organo_id',array("label"=>"Hacia la Entidad:"));
		//echo $this->Form->input('cargo_id');
		echo $this->Form->input('tipo_personal_id',array("label"=>"Estado Laboral"));
		//echo $this->Form->input('condicion_id',array("label"=>"Condicion Laboral Inicial"));
		//echo $this->Form->input('final_condicion_id',array("label"=>"Condicion Laboral Final","type"=>"select","options"=>$condicions));
		//echo $this->Form->input('completado');
		//echo $this->Form->input('autor_id');
		//echo $this->Form->input('fecha_inicio');
		//echo $this->Form->input('fecha_fin');


		echo $this->Form->input('tipo_movimiento_id',array("label"=>"Tipo de Movimiento","options" => $tipo_movimientos  ));
		echo $this->Form->input('tipo_desplazamiento_id',array("label"=>"Tipo de Desplazamiento" ,"options"=> $tipo_desplazamientos ));

		echo $this->Form->input('nro_documento');
		echo $this->Form->input('fecha_doc',array("label"=>"Fecha de Emisión de Documento","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));
		echo $this->Form->input('fecha_oficina',array("label"=>"Fecha de Recepción de Documento","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));


		echo $this->Form->input('file',array("type"=>"file","label"=>"Archivo"));
	?>
	</fieldset>
<div class="submit">
	<input type="submit" value="Guardar" /> 
	<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>
</div>
</div>

