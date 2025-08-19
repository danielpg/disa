<div class="organos form">
<?php echo $this->Form->create('Organo');?>
	<fieldset>
		<legend><?php __('Agregar Organo'); ?></legend>
	<?php
		echo $this->Form->input('nombre');
		echo $this->Form->input('parent_id');
		echo $this->Form->input('lft');
		echo $this->Form->input('rght');
	?>
	</fieldset>
<?php echo $this->Form->end(__('Grabar', true));?>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Listado Organos', true), array('action' => 'index'));?></li>
	</ul>
</div>