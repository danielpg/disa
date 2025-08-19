<div class="Profesion view">
<h2><?php  __('Profesion');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $Profesion['Profesion']['id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nombre'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $Profesion['Profesion']['nombre']; ?>
			&nbsp;
		</dd>

	</dl>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Editar Profesion', true), array('action' => 'edit', $Profesion['Profesion']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Eliminar Profesion', true), array('action' => 'delete', $Profesion['Profesion']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $Profesion['Profesion']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Profesiones', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Profesion', true), array('action' => 'add')); ?> </li>
	</ul>
</div>
