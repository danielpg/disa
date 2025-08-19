<div class="grupoOcupacionals view">
<h2><?php  __('Grupo Ocupacional');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $grupoOcupacional['GrupoOcupacional']['id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nombre'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $grupoOcupacional['GrupoOcupacional']['nombre']; ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Editar Grupo Ocupacional', true), array('action' => 'edit', $grupoOcupacional['GrupoOcupacional']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Eliminar Grupo Ocupacional', true), array('action' => 'delete', $grupoOcupacional['GrupoOcupacional']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $grupoOcupacional['GrupoOcupacional']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Grupo Ocupacionals', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Grupo Ocupacional', true), array('action' => 'add')); ?> </li>
	</ul>
</div>
