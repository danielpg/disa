

<div class="organos index">
	<h2><?php __('Entidades');?> </h2>
<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>
<span class="lbutton"><?php echo $this->Html->link(__('Agregar Nuevo', true), array('action' => 'add')); ?></span>

	<table cellpadding="0" cellspacing="0">
	<tr>

	
			<th>Nombre</th>

			<!--th><?php //echo //$this->Paginator->sort('id');?></th>
			<th><?php //echo //$this->Paginator->sort('nombre');?></th>
			<th><?php// echo $this->Paginator->sort('parent_id');?></th-->
			<th class="actions"><?php __('Acciones');?></th>
	</tr>

	<?php
	$i = 0;
	foreach ($orglist as $id => $organo):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td><?php 
			$tmp = str_replace("__","&nbsp; &nbsp; &nbsp; &nbsp;&nbsp;",$organo);
			$parts = explode("&nbsp;&nbsp;",$tmp);					
			$ult = array_pop($parts);
			$parts[] = "&raquo; ".$ult;
		if(isset($inactivos[$id])){
			echo "<span style='color:gray'>".implode("&nbsp;&nbsp;",$parts)." (Inactivo)</span>"; 
		} else {
			echo implode("&nbsp;&nbsp;",$parts);
		}

		?>&nbsp;</td>
		<td class="actions">
			<?php //echo $this->Html->link(__('Ver', true), array('action' => 'view', $organo['Organo']['id'])); ?>
			<?php echo $this->Html->link(__('Editar', true), array('action' => 'edit', $id)); ?>
			<?php echo $this->Html->link(__('Eliminar', true), array('action' => 'delete', $id), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $id)); ?>
		</td>
	</tr>
<?php endforeach; ?>


	</table>
	<p>
	<?php
	/*echo $this->Paginator->counter(array(
	'format' => __('Pagina %page% de %pages%, mostrando %current% filas de un total de %count%', true)
	));*/
	?>	</p>

	<!--div class="paging">
		<?php //echo $this->Paginator->prev('<< ' . __('atras', true), array(), null, array('class'=>'disabled'));?>
	 | 	<?php //echo $this->Paginator->numbers();?>
 |
		<?php //echo $this->Paginator->next(__('siguiente', true) . ' >>', array(), null, array('class' => 'disabled'));?>
	</div-->
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Nuevo Organo', true), array('action' => 'add')); ?></li>
	</ul>
</div>
