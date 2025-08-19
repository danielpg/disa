<div class="Condicion view">
<h2><?php  __('Condicion');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $Condicion['Condicion']['id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nombre'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $Condicion['Condicion']['nombre']; ?>
			&nbsp;
		</dd>

	</dl>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Editar Condicion', true), array('action' => 'edit', $Condicion['Condicion']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Eliminar Condicion', true), array('action' => 'delete', $Condicion['Condicion']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $Condicion['Condicion']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Condicions', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Condicion', true), array('action' => 'add')); ?> </li>
	</ul>
</div>
