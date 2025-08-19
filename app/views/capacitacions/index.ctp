<?php $this->Paginator->options(array('url' =>array("?"=>$this->params['url_filtered']))); ?>

<div class="Capacitacions index">
	<h2><?php __('Capacitaciones');?></h2>
<span class="lbutton"><a href="<?php echo Router::url(array("controller"=>"registros","action"=>"index")); ?>" >Regresar</a></span>

<span class="lbutton"><?php echo $this->Html->link(__('Agregar Nuevo', true), array('action' => 'add',"?"=>$this->params['url_filtered'])); ?></span>


	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort("Legajo",'registro_id');?></th>
			<th><?php echo $this->Paginator->sort("Tipo",'tipo_capacitacion_id');?></th>
			<th><?php echo $this->Paginator->sort("Fecha Doc.",'fecha');?></th>
			<th><?php echo $this->Paginator->sort('horas_academicas');?></th>
			<th><?php echo $this->Paginator->sort('creditos');?></th>
			<th><?php echo $this->Paginator->sort("Descripción",'nombre');?></th>
			<th class="actions"><?php __('Acciones');?></th>
	</tr>
	<?php
	$i = 0;
	foreach ($Capacitacions as $Capacitacion):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td><?php echo $Capacitacion['Registro']['apellido_paterno']." ".$Capacitacion['Registro']['apellido_materno'].", ".$Capacitacion['Registro']['nombres']; ?>&nbsp;</td>
		<td><?php echo $Capacitacion['TipoCapacitacion']['nombre']; ?>&nbsp;</td>
		<td><?php echo $Capacitacion['Capacitacion']['fecha']; ?>&nbsp;</td>
		<td><?php echo $Capacitacion['Capacitacion']['horas_academicas']; ?>&nbsp;</td>
		<td><?php echo $Capacitacion['Capacitacion']['creditos']; ?>&nbsp;</td>
		<td><?php echo $Capacitacion['Capacitacion']['nombre']; ?>&nbsp;</td>

		<td class="actions">
<div style="position:relative;top:3px">	
			<?php if(!empty($Capacitacion['Capacitacion']['archivo'])): ?>	
			<a target="_blank" href="<?php echo $this->Html->filepath($Capacitacion['Capacitacion'],"uploads","archivo") ?>">Archivo</a>
			<?php endif; ?>
			<?php //echo $this->Html->link(__('Ver', true), array('action' => 'view', $Capacitacion['Capacitacion']['id'],"?"=>$this->params['url_filtered'])); ?>
			<?php echo $this->Html->link(__('Editar', true), array('controller'  => "capacitacions",'action' => 'edit', $Capacitacion['Capacitacion']['id'],"?"=>$this->params['url_filtered'])); ?>
			<?php echo $this->Html->link(__('Eliminar', true), array('controller' => "capacitacions",'action' => 'delete', $Capacitacion['Capacitacion']['id'],"?"=>$this->params['url_filtered']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $Capacitacion['Capacitacion']['id'])); ?>
</div>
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
		<?php echo $this->Paginator->next(__('siguiente', true) . ' >>', array("?"=>$this->params['url_filtered']), null, array('class' => 'disabled'));?>
	</div>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Nuevo Capacitacions', true), array('action' => 'add')); ?></li>
	</ul>
</div>
