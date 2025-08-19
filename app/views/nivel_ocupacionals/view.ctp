<div class="nivelOcupacionals view">
<h2><?php  __('Nivel Ocupacional');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $nivelOcupacional['NivelOcupacional']['id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nombre'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $nivelOcupacional['NivelOcupacional']['nombre']; ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Editar Nivel Ocupacional', true), array('action' => 'edit', $nivelOcupacional['NivelOcupacional']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Eliminar Nivel Ocupacional', true), array('action' => 'delete', $nivelOcupacional['NivelOcupacional']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $nivelOcupacional['NivelOcupacional']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Nivel Ocupacionals', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Nivel Ocupacional', true), array('action' => 'add')); ?> </li>
	</ul>
</div>
