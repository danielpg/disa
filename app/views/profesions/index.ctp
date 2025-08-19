<div class="Profesions index">
	<h2><?php __('Profesiones');?></h2>

<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>

<span class="lbutton"><?php echo $this->Html->link(__('Agregar Nuevo', true), array('action' => 'add')); ?></span>


	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort('id');?></th>
			<th><?php echo $this->Paginator->sort('nombre');?></th>
			<th class="actions"><?php __('Acciones');?></th>
	</tr>
	<?php
	$i = 0;
	foreach ($Profesions as $Profesion):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td><?php echo $Profesion['Profesion']['id']; ?>&nbsp;</td>
		<td><?php echo $Profesion['Profesion']['nombre']; ?>&nbsp;</td>
		<td class="actions">
			<?php //echo $this->Html->link($this->Html->image("ver.png"), array('action' => 'view', $Profesion['Profesion']['id'])); ?>
			<?php echo $this->Html->link(__('Ver', true), array('action' => 'view', $Profesion['Profesion']['id'])); ?>
			<?php echo $this->Html->link(__('Editar', true), array('action' => 'edit', $Profesion['Profesion']['id'])); ?>
			<?php echo $this->Html->link(__('Eliminar', true), array('action' => 'delete', $Profesion['Profesion']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $Profesion['Profesion']['id'])); ?>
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
		<?php echo $this->Paginator->prev('<< ' . __('atras', true), array(), null, array('class'=>'disabled'));?>
	 | 	<?php echo $this->Paginator->numbers();?>
 |
		<?php echo $this->Paginator->next(__('siguiente', true) . ' >>', array(), null, array('class' => 'disabled'));?>
	</div>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Nuevo Profesions', true), array('action' => 'add')); ?></li>
	</ul>
</div>
