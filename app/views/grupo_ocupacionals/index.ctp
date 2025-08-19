<div class="grupoOcupacionals index">
	<h2><?php __('Grupo Ocupacional');?></h2>

<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>

<span class="lbutton"><?php echo $this->Html->link(__('Agregar Nuevo', true), array('action' => 'add')); ?></span>

	<table cellpadding="0" cellspacing="0">
	<tr>
			<th>Nombre</th>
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

	<?php
	$i = 0;
	foreach ($grupoOcupacionals as $grupoOcupacional):
		continue;
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td><?php echo $grupoOcupacional['GrupoOcupacional']['nombre']; ?>&nbsp;</td>
		<td class="actions">
			<?php //echo $this->Html->link(__('Ver', true), array('action' => 'view', $grupoOcupacional['GrupoOcupacional']['id'])); ?>
			<?php echo $this->Html->link(__('Editar', true), array('action' => 'edit', $grupoOcupacional['GrupoOcupacional']['id'])); ?>
			<?php echo $this->Html->link(__('Eliminar', true), array('action' => 'delete', $grupoOcupacional['GrupoOcupacional']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $grupoOcupacional['GrupoOcupacional']['id'])); ?>
		</td>
	</tr>
<?php endforeach; 

?>
	</table>
</div>

