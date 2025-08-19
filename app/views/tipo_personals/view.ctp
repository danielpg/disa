<div class="tipoPersonals view">
<h2><?php  __('Tipo Personal');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $tipoPersonal['TipoPersonal']['id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nombre'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $tipoPersonal['TipoPersonal']['nombre']; ?>
			&nbsp;
		</dd>

	</dl>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Editar Tipo Personal', true), array('action' => 'edit', $tipoPersonal['TipoPersonal']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Eliminar Tipo Personal', true), array('action' => 'delete', $tipoPersonal['TipoPersonal']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $tipoPersonal['TipoPersonal']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Tipo Personals', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Tipo Personal', true), array('action' => 'add')); ?> </li>
	</ul>
</div>
