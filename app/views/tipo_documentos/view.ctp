<div class="tipoDocumentos view">
<h2><?php  __('Tipo Documento');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $tipoDocumento['TipoDocumento']['id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nombre'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $tipoDocumento['TipoDocumento']['nombre']; ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Editar Tipo Documento', true), array('action' => 'edit', $tipoDocumento['TipoDocumento']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Eliminar Tipo Documento', true), array('action' => 'delete', $tipoDocumento['TipoDocumento']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $tipoDocumento['TipoDocumento']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Tipo Documentos', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Tipo Documento', true), array('action' => 'add')); ?> </li>
	</ul>
</div>
