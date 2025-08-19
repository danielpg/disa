<div class="registros form">
<?php echo $this->Form->create('Registro', array('type' => 'file')); ?>


<div  id="tabs" class="registros view ctabs">
 <ul>
    <li><a href="#tabs-1">Datos Personales</a></li>
    <li><a href="#tabs-2">Datos Laborales</a></li>
</ul>


<div id="tabs-1">
	<fieldset>
	<legend><?php __('Datos Personales'); ?></legend>
	<div>
	<div style="float:left;width:300px">
	<?php	echo $this->Form->input('nro_ficha');	?>
	<?php	echo $this->Form->input('nombres');	?>
	<?php	echo $this->Form->input('apellido_paterno');	?>
	<?php	echo $this->Form->input('apellido_materno');	?>
	<?php	echo $this->Form->input('dni',array("label"=>"DNI"));	?>
	<?php	echo $this->Form->input('fecha_nacimiento',array("minYear"=>"1900","maxYear"=>date("Y")));	?>
	<?php //	echo $this->Form->input('fecha_fallecimiento',array("minYear"=>"1900","maxYear"=>date("Y")));	?>


	<?php	
			foreach($campos as $campo){
				if($campo["Campo"]["estado"]==1){
					echo $this->Form->input($campo["Campo"]["original"],array("label"=>$campo["Campo"]["campo_alias"]));	
				}
			}
	?>

	<?php	//echo $this->Form->input('ruc');	?>
	</div>
	<div style="float:left;width:300px">
	<?php	echo $this->Form->input('domicilio');	?>
	<?php	echo $this->Form->input('telefono');	?>
	<?php	echo $this->Form->input('celular');	?>
	<?php	echo $this->Form->input('email');	?>
	<?php	echo $this->Form->input('sexo',array("type"=>"select","options"=>array(1 => "Masculino",2 => "Femenino")));	?>
	<?php	echo $this->Form->input('estado_civil_id');	?>
	<?php	echo $this->Form->input('profesion_id');	?>
	<?php	echo $this->Form->input('file',array("type"=>"file","label"=>"Foto"));	?>
	</div>
	<div class="cl"></div>

	<div class="submit"><input type="submit" value="Grabar" /></div>
	

</fieldset>

</div>
<div id="tabs-2">

<fieldset><legend>Datos Laborales</legend>

<?php	echo $this->Form->input('tipo_personal_id');	?>
<?php	echo $this->Form->input('grupo_ocupacional_id');	?>
<?php	echo $this->Form->input('nivel_ocupacional_id');	?>
<?php	echo $this->Form->input('organo_id',array("options"=>$orglist));	?>
<?php	echo $this->Form->input('cargo_id');	?>
<?php	echo $this->Form->input('condicion_id');	?>

<div class="submit"><input type="submit" value="Grabar" /></div>
</fieldset>

</div>
</div>

<?php //echo $this->Form->end(__('Grabar', true));?>
</form>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Listado Registros', true), array('action' => 'index'));?></li>
		<li><?php echo $this->Html->link(__('Listado Organos', true), array('controller' => 'organos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Organo', true), array('controller' => 'organos', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Cargos', true), array('controller' => 'cargos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Cargo', true), array('controller' => 'cargos', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Profesions', true), array('controller' => 'profesions', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Profesion', true), array('controller' => 'profesions', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Condicions', true), array('controller' => 'condicions', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Condicion', true), array('controller' => 'condicions', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Grupo Ocupacionals', true), array('controller' => 'grupo_ocupacionals', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Grupo Ocupacional', true), array('controller' => 'grupo_ocupacionals', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Nivel Ocupacionals', true), array('controller' => 'nivel_ocupacionals', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Nivel Ocupacional', true), array('controller' => 'nivel_ocupacionals', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Estado Civils', true), array('controller' => 'estado_civils', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Estado Civil', true), array('controller' => 'estado_civils', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Capacitacions', true), array('controller' => 'capacitacions', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Capacitacion', true), array('controller' => 'capacitacions', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Documentos', true), array('controller' => 'documentos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Documento', true), array('controller' => 'documentos', 'action' => 'add')); ?> </li>
	</ul>
</div>

  <script>
  //$(function() {
    $( "#tabs" ).tabs();
 // });
  </script>
