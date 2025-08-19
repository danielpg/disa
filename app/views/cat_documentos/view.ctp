<div class="catDocumentos view">
<h2><?php  __('Legado de  Documento');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $catDocumento['CatDocumento']['id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nombre'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $catDocumento['CatDocumento']['nombre']; ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Editar Cat Documento', true), array('action' => 'edit', $catDocumento['CatDocumento']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Eliminar Cat Documento', true), array('action' => 'delete', $catDocumento['CatDocumento']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $catDocumento['CatDocumento']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Listado Cat Documentos', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('Nuevo Cat Documento', true), array('action' => 'add')); ?> </li>
	</ul>
</div>
