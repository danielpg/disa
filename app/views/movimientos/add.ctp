
<div class="movimientos form">
<?php  $this->Form->create('Movimiento');?>
<form enctype="multipart/form-data" method="post">
	<fieldset style="width:600px">
		<legend><?php __('Agregar Movimiento'); ?></legend>
	<?php

		if(isset($this->params["url"]["registro_id"])){

			$item = ClassRegistry::getObject("controller")->Registro->findById($this->params["url"]["registro_id"]);

			echo "<div class='topnombre'>NOMBRE: ".$item["Registro"]["apellido_paterno"]." ".$item["Registro"]["apellido_materno"].", ".$item["Registro"]["nombres"];
			echo "<br>DNI: ".$item["Registro"]["dni"];
			echo "</div>";
	?>
	<div class="input select">
		<label >Entidad Origen</label>
		<div style="border:1px solid black;padding:2px;width:300px"><?php echo $item["Organo"]["nombre"]; ?></div>
	</div>
<?php
			echo $this->Form->input('registro_id',array("type"=>"hidden","value"=>$this->params["url"]["registro_id"]));	

			//echo $this->Form->input('registro_id',array("options"=>ClassRegistry::getObject("controller")->Registro->find("list",array("conditions"=>array("Registro.id"=>$this->params["url"]["registro_id"])))));
		} else {
			echo $this->Form->input('registro_name',array("label"=>"Registro","id"=>"FormRegistroName"));
			echo $this->Form->input('registro_id',array("type"=>"hidden","id"=>"FormRegistroId"));	
		}

		//echo $this->Form->input('inicial_organo_id',array("label"=>"De la Entidad:","options"=>$organos));
		//echo $this->Form->input('organo_id',array("label"=>"Hacia la Entidad:"));


		echo $this->Form->input('hacia_entidad');
?>

	<?php	echo $this->Form->input('org1',array("id"=>"org1","type"=>"select","options"=>$direcciones,"label"=>"Hacia Entidad"));	?>

	<?php	echo $this->Form->input('org2',array("id"=>"org2",'xempty'=>true,"type"=>"select","options"=>$redes,"label"=>"Red"));	?>

	<div class="input select">
		<label >Micro Red</label>
		<select name="data[Movimiento][org3]" id="org3">

		</select>
	</div>
	<div class="input select">
		<label >Establecimiento</label>
		<select name="data[Movimiento][org4]" id="org4">

		</select>
	</div>

<?php
		//echo $this->Form->input('cargo_id');
		echo $this->Form->input('tipo_personal_id',array("label"=>"Estado Laboral"));
		//echo $this->Form->input('condicion_id');
		//echo $this->Form->input('final_condicion_id',array("type"=>"select","options"=>$condicions));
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

<script>
    $("#org3").jCombo("<?php echo Router::url("/registros/combo_organos") ?>?id=", { 	
		parent: "#org2" 	
		<?php if(!empty($this->data["Movimiento"]["org3"]))echo ",selected_value:".$this->data["Movimiento"]["org3"]; ?>
		<?php if(!empty($this->data["Movimiento"]["org3"]))echo ",parent_value:".$this->data["Movimiento"]["org2"]; ?>
	});
    $("#org4").jCombo("<?php echo Router::url("/registros/combo_organos") ?>?id=", { 	
		parent: "#org3" 	
		<?php if(!empty($this->data["Movimiento"]["org4"]))echo ",selected_value:".$this->data["Movimiento"]["org4"]; ?>
		<?php if(!empty($this->data["Movimiento"]["org4"]))echo ",parent_value:".$this->data["Movimiento"]["org3"]; ?>	
	});
</script>
