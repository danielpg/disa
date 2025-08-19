<div class="documentos form">
<?php  $this->Form->create('Documento',array("type"=>"file"));?>
<form enctype="multipart/form-data" method="post">
	<fieldset style="width:400px">
		<legend><?php __('Editar Documento'); ?></legend>
	<?php
		echo $this->Form->input('id');
		//echo $this->Form->input('registro_id',array("options"=>ClassRegistry::getObject("controller")->Registro->find("list",array("conditions"=>array("Registro.id"=>$this->data["Documento"]["registro_id"])))));

			$item = ClassRegistry::getObject("controller")->Registro->findBasic($this->data["Documento"]["registro_id"]);

			echo "<div class='topnombre'>NOMBRE: ".$item["Registro"]["apellido_paterno"]." ".$item["Registro"]["apellido_materno"].", ".$item["Registro"]["nombres"];
			echo "<br>DNI: ".$item["Registro"]["dni"]."</div>";

		echo $this->Form->input('registro_id',array("type"=>"hidden"));	

		echo $this->Form->input('cat_documento_id',array("label"=>"Legajo"));
		echo $this->Form->input('tipo_documento_id',array("label"=>"Documento"));
		echo $this->Form->input('tipo_oficio_id',array("label"=>"Tipo de Documento"));

		echo $this->Form->input('descripcion',array("label"=>"Descripción del Documento","xstyle"=>"width:150px"));
		echo $this->Form->input('instituto',array("label"=>"Institución que emite el Documento","xstyle"=>"width:150px"));

		echo $this->Form->input('nro_ficha',array("label"=>"Nro Documento","style"=>"width:150px"));
		echo $this->Form->input('fecha',array("label"=>"Fecha de Emisión de Documento","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));
		echo $this->Form->input('fecha_oficina',array("type"=>"date","label"=>"Fecha de Recepción de Documento","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));

		echo $this->Form->input('file',array("type"=>"file","label"=>"Archivo"));
		echo $this->Form->input('nombre',array("label"=>"Observaciones"));

		echo $this->Form->input('fin_vigencia',array("type"=>"date","label"=>"Fin de Vigencia","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));

	?>
	</fieldset>
<div class="submit">
	<input type="submit" value="Grabar" /> 
	<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>
</div>
</form>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Eliminar', true), array('action' => 'delete', $this->Form->value('Documento.id')), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $this->Form->value('Documento.id'))); ?></li>
		<li><?php echo $this->Html->link(__('Listado Documentos', true), array('action' => 'index'));?></li>
	</ul>
</div>


<script>
  /*  $("#DocumentoCatDocumentoId").jCombo("<?php echo Router::url("/registros/combo_tipodocumentos") ?>", { 
		<?php if(!empty($this->data["Documento"]["cat_documento_id"]))echo "selected_value:".$this->data["Documento"]["cat_documento_id"]; ?>
	} );*/
    $("#DocumentoTipoDocumentoId").jCombo("<?php echo Router::url("/registros/combo_tipodocumentos") ?>?id=", { 		
		parent: "#DocumentoCatDocumentoId" 
		<?php if(!empty($this->data["Documento"]["tipo_documento_id"]))echo ",selected_value:".$this->data["Documento"]["tipo_documento_id"]; ?>
		<?php if(!empty($this->data["Documento"]["cat_documento_id"]))echo ",parent_value:".$this->data["Documento"]["cat_documento_id"]; ?>
	});	

</script>
