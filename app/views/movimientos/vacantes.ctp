<?php $this->Paginator->options(array('url' =>array("?"=>$this->params['url_filtered']))); ?>

<div class="movimientos index">
	<h2><?php __('Movimientos');?></h2>


<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>

<span class="lbutton"><?php echo $this->Html->link(__('Agregar Nuevo', true), array('action' => 'add',"?"=>$this->params['url_filtered'])); ?></span>

	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort('registro_id');?></th>
			<th><?php echo $this->Paginator->sort('organo_id');?></th>
			<th><?php echo $this->Paginator->sort('cargo_id');?></th>
			<th><?php echo $this->Paginator->sort('tipo_personal_id');?></th>
			<th><?php echo $this->Paginator->sort('condicion_id');?></th>
			<th><?php echo $this->Paginator->sort('fecha_inicio');?></th>
			<th><?php echo $this->Paginator->sort('fecha_fin');?></th>
			<th class="actions"><?php __('Actions');?></th>
	</tr>
	<?php
	$i = 0;
	foreach ($movimientos as $movimiento):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td><?php echo $movimiento['Registro']['apellido_paterno']." ".$movimiento['Registro']['apellido_materno'].", ".$movimiento['Registro']['nombres']; 
			//$this->Html->link($movimiento['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $movimiento['Organo']['id'])); 
			?>&nbsp;</td>
		<td>
			<?php echo $movimiento['Organo']['nombre'];//echo $this->Html->link($movimiento['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $movimiento['Organo']['id'])); ?>
		</td>
		<td>
			<?php echo $movimiento['Cargo']['nombre'];// echo $this->Html->link($movimiento['Cargo']['nombre'], array('controller' => 'cargos', 'action' => 'view', $movimiento['Cargo']['id'])); ?>
		</td>
		<td>
			<?php echo $movimiento['TipoPersonal']['nombre'];//echo $this->Html->link($movimiento['TipoPersonal']['nombre'], array('controller' => 'tipo_personals', 'action' => 'view', $movimiento['TipoPersonal']['id'])); ?>
		</td>
		<td>
			<?php echo $movimiento['Condicion']['nombre'];//echo $this->Html->link($movimiento['Condicion']['nombre'], array('controller' => 'condicions', 'action' => 'view', $movimiento['Condicion']['id'])); ?>
		</td>
		<td><?php echo $movimiento['Movimiento']['fecha_inicio']; ?>&nbsp;</td>
		<td><?php echo $movimiento['Movimiento']['fecha_fin']; ?>&nbsp;</td>
		<td class="actions">
			<?php //echo $this->Html->link(__('View', true), array('action' => 'view', $movimiento['Movimiento']['id'],"?"=>$this->params['url_filtered'])); ?>
			<?php echo $this->Html->link(__('Edit', true), array('action' => 'edit', $movimiento['Movimiento']['id'],"?"=>$this->params['url_filtered'])); ?>
			<?php //echo $this->Html->link(__('Delete', true), array('action' => 'delete', $movimiento['Movimiento']['id'],"?"=>$this->params['url_filtered']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $movimiento['Movimiento']['id'])); ?>
		</td>
	</tr>
<?php endforeach; ?>
	</table>
	<p>
	<?php
	echo $this->Paginator->counter(array(
	'format' => __('Pagina %page% de %pages%, mostrando %current% filas de un total de %count%', true)
	));
	?>	</p>

	<div class="paging">
		<?php echo $this->Paginator->prev('<< ' . __('previous', true), array(), null, array('class'=>'disabled'));?>
	 | 	<?php echo $this->Paginator->numbers();?>
 |
		<?php echo $this->Paginator->next(__('next', true) . ' >>', array(), null, array('class' => 'disabled'));?>
	</div>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>
		<li><?php //echo $this->Html->link(__('New Movimiento', true), array('action' => 'add')); ?></li>
		<li><?php //echo $this->Html->link(__('List Organos', true), array('controller' => 'organos', 'action' => 'index')); ?> </li>
		<li><?php //echo $this->Html->link(__('New Organo', true), array('controller' => 'organos', 'action' => 'add')); ?> </li>
		<li><?php //echo $this->Html->link(__('List Cargos', true), array('controller' => 'cargos', 'action' => 'index')); ?> </li>
		<li><?php //echo $this->Html->link(__('New Cargo', true), array('controller' => 'cargos', 'action' => 'add')); ?> </li>
		<li><?php //echo $this->Html->link(__('List Condicions', true), array('controller' => 'condicions', 'action' => 'index')); ?> </li>
		<li><?php //echo $this->Html->link(__('New Condicion', true), array('controller' => 'condicions', 'action' => 'add')); ?> </li>
		<li><?php //echo $this->Html->link(__('List Tipo Personals', true), array('controller' => 'tipo_personals', 'action' => 'index')); ?> </li>
		<li><?php //echo $this->Html->link(__('New Tipo Personal', true), array('controller' => 'tipo_personals', 'action' => 'add')); ?> </li>
	</ul>
</div>
