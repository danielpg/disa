<div class="nivelOcupacionals index">
	<h2><?php __('Nivel Ocupacional');?></h2>
<span class="lbutton"><?php echo $this->Html->link(__('Agregar Nuevo', true), array('action' => 'add')); ?></span>


	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort('id');?></th>
			<th><?php echo $this->Paginator->sort('nombre');?></th>
			<th class="actions"><?php __('Acciones');?></th>
	</tr>
	<?php
	$i = 0;
	foreach ($nivelOcupacionals as $nivelOcupacional):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td><?php echo $nivelOcupacional['NivelOcupacional']['id']; ?>&nbsp;</td>
		<td><?php echo $nivelOcupacional['NivelOcupacional']['nombre']; ?>&nbsp;</td>
		<td class="actions">
			<?php // echo $this->Html->link(__('Ver', true), array('action' => 'view', $nivelOcupacional['NivelOcupacional']['id'])); ?>
			<?php echo $this->Html->link(__('Editar', true), array('action' => 'edit', $nivelOcupacional['NivelOcupacional']['id'])); ?>
			<?php echo $this->Html->link(__('Eliminar', true), array('action' => 'delete', $nivelOcupacional['NivelOcupacional']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $nivelOcupacional['NivelOcupacional']['id'])); ?>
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
		<li><?php echo $this->Html->link(__('Nuevo Nivel Ocupacional', true), array('action' => 'add')); ?></li>
	</ul>
</div>
