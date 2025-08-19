<div class="estadoCivils view">
<h2><?php  __('Estado Civil');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $estadoCivil['EstadoCivil']['id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nombre'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $estadoCivil['EstadoCivil']['nombre']; ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Editar Estado Civil', true), array('action' => 'edit', $estadoCivil['EstadoCivil']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Eliminar Estado Civil', true), array('action' => 'delete', $estadoCivil['EstadoCivil']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $estadoCivil['EstadoCivil']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Estado Civils', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Estado Civil', true), array('action' => 'add')); ?> </li>
	</ul>
</div>
