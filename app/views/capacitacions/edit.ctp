<div class="tipoPersonals form">
<form enctype="multipart/form-data" method="post" xaccept-charset="utf-8">
<?php $this->Form->create('Capacitacion',array("type"=>"file"));?>
	<fieldset style="width:620px">
		<legend>Editar Capacitación</legend>
	<?php
		echo $this->Form->input('id');
		//echo $this->Form->input('registro_id',array("options"=>ClassRegistry::getObject("controller")->Registro->find("list",array("conditions"=>array("Registro.id"=>$this->data["Capacitacion"]["registro_id"])))));

		$item = ClassRegistry::getObject("controller")->Registro->findBasic($this->data["Capacitacion"]["registro_id"]);
		echo "<div class='topnombre'>NOMBRE: ".$item["Registro"]["apellido_paterno"]." ".$item["Registro"]["apellido_materno"].", ".$item["Registro"]["nombres"];
		echo "<br>DNI: ".$item["Registro"]["dni"]."</div>";
		echo $this->Form->input('registro_id',array("type"=>"hidden","id"=>"FormRegistroId"));

		echo $this->Form->input('nombre',array("label"=>"Descripción de la Capacitación"));

		echo $this->Form->input('tipo_institucion',array("label"=>"Institución Educativa","type"=>"select","options"=>array_cpval2key(array("CENTRO DE CAPACITACION","COLEGIO","INSTITUTO","UNIVERSIDAD"))));
		echo $this->Form->input('institucion',array("label"=>"Nombre de Institución Educativa"));

		echo $this->Form->input('area_capacitacion_id',array("type"=>"select","label"=>"Area de Capacitación","options"=>$area_capacitacions));

		echo $this->Form->input('tipo_capacitacion_id',array("type"=>"select","label"=>"Documento de Capacitación","options"=>$tipo_capacitacions));


		echo $this->Form->input('file',array("type"=>"file","label"=>"Archivo"));

		echo $this->Form->input('horas_academicas',array("style"=>"width:50px"));
		echo $this->Form->input('creditos',array("style"=>"width:50px"));

		echo $this->Form->input('fecha',array("label"=>"Fecha de Emisión de Documento","type"=>"date","maxYear"=>date("Y"),"minYear"=>date("Y") - 50,"dateFormat"=>"DMY"));
		echo $this->Form->input('fecha_oficina',array("label"=>"Fecha de Recepción de Documento","type"=>"date","maxYear"=>date("Y"),"minYear"=>date("Y") - 50,"dateFormat"=>"DMY"));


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

		<li><?php echo $this->Html->link(__('Eliminar', true), array('action' => 'delete', $this->Form->value('Capacitacion.id')), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $this->Form->value('Capacitacion.id'))); ?></li>
		<li><?php echo $this->Html->link(__('Listado Capacitacions', true), array('action' => 'index'));?></li>
	</ul>
</div>
