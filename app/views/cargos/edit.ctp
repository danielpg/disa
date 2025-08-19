<div class="cargos form">
<?php echo $this->Form->create('Cargo');?>
	<fieldset>
		<legend><?php __('Editar Cargo'); ?></legend>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('nombre');
		//echo $this->Form->input('parent_id');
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

		<li><?php echo $this->Html->link(__('Eliminar', true), array('action' => 'delete', $this->Form->value('Cargo.id')), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $this->Form->value('Cargo.id'))); ?></li>
		<li><?php echo $this->Html->link(__('Listado Cargos', true), array('action' => 'index'));?></li>
	</ul>
</div>
