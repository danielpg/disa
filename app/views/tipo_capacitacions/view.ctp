<div class="Capacitacion view">
<h2><?php  __('Capacitacion');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $Capacitacion['Capacitacion']['id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nombre'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $Capacitacion['Capacitacion']['nombre']; ?>
			&nbsp;
		</dd>

	</dl>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Editar Capacitacion', true), array('action' => 'edit', $Capacitacion['Capacitacion']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Eliminar Capacitacion', true), array('action' => 'delete', $Capacitacion['Capacitacion']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $Capacitacion['Capacitacion']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Capacitacions', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Capacitacion', true), array('action' => 'add')); ?> </li>
	</ul>
</div>
