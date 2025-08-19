<div class="cargos view">
<h2><?php  __('Cargo');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $cargo['Cargo']['id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nombre'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $cargo['Cargo']['nombre']; ?>
			&nbsp;
		</dd>
		<!--dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Parent Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $cargo['Cargo']['parent_id']; ?>
			&nbsp;
		</dd-->
	</dl>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Editar Cargo', true), array('action' => 'edit', $cargo['Cargo']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Eliminar Cargo', true), array('action' => 'delete', $cargo['Cargo']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $cargo['Cargo']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Cargos', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Cargo', true), array('action' => 'add')); ?> </li>
	</ul>
</div>
