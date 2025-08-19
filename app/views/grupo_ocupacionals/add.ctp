<div class="grupoOcupacionals form">
<?php echo $this->Form->create('GrupoOcupacional');?>
	<fieldset>
		<legend><?php __('Agregar Grupo Ocupacional'); ?></legend>
	<?php
		echo $this->Form->input('nombre');
		echo $this->Form->input('parent_id',array("options"=>$orglist));
		//echo $this->Form->input('estado',array("label"=>"Estado","type"=>"select","options"=>array(1 => "Activo",0 => "Inactivo")));
	?>
	</fieldset>
<div class="submit">
	<input type="submit" value="Grabar" /> 
	<span class="lbutton"><?php echo $this->Html->link(__('Regresar', true), array('action' => 'index')); ?></span>
</div>
</form>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Listado Grupo Ocupacionals', true), array('action' => 'index'));?></li>
	</ul>
</div>
