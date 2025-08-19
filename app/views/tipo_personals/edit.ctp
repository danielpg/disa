<div class="tipoPersonals form">
<?php echo $this->Form->create('TipoPersonal');?>
	<fieldset>
		<legend><?php __('Editar Tipo Personal'); ?></legend>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('nombre');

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

		<li><?php echo $this->Html->link(__('Eliminar', true), array('action' => 'delete', $this->Form->value('TipoPersonal.id')), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $this->Form->value('TipoPersonal.id'))); ?></li>
		<li><?php echo $this->Html->link(__('Listado Tipo Personals', true), array('action' => 'index'));?></li>
	</ul>
</div>
