<div class="movimientos view">
<h2><?php  __('Movimiento');?></h2>
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $movimiento['Movimiento']['id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Registro Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $movimiento['Movimiento']['registro_id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Organo'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->link($movimiento['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $movimiento['Organo']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Cargo'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->link($movimiento['Cargo']['nombre'], array('controller' => 'cargos', 'action' => 'view', $movimiento['Cargo']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Tipo Personal'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->link($movimiento['TipoPersonal']['nombre'], array('controller' => 'tipo_personals', 'action' => 'view', $movimiento['TipoPersonal']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Condicion'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $this->Html->link($movimiento['Condicion']['nombre'], array('controller' => 'condicions', 'action' => 'view', $movimiento['Condicion']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Completado'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $movimiento['Movimiento']['completado']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Autor Id'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $movimiento['Movimiento']['autor_id']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha Inicio'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $movimiento['Movimiento']['fecha_inicio']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha Fin'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $movimiento['Movimiento']['fecha_fin']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Archivo'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $movimiento['Movimiento']['archivo']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Created'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $movimiento['Movimiento']['created']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Modified'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $movimiento['Movimiento']['modified']; ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Movimiento', true), array('action' => 'edit', $movimiento['Movimiento']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('Delete Movimiento', true), array('action' => 'delete', $movimiento['Movimiento']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $movimiento['Movimiento']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('List Movimientos', true), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Movimiento', true), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Organos', true), array('controller' => 'organos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Organo', true), array('controller' => 'organos', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Cargos', true), array('controller' => 'cargos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Cargo', true), array('controller' => 'cargos', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Condicions', true), array('controller' => 'condicions', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Condicion', true), array('controller' => 'condicions', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Tipo Personals', true), array('controller' => 'tipo_personals', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Tipo Personal', true), array('controller' => 'tipo_personals', 'action' => 'add')); ?> </li>
	</ul>
</div>
