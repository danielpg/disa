<div class="registros index">
	<h2><?php __('Historial');?></h2>
<div style="height:15px;padding-top:10px">
<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>
</div>
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th>Autor </th>
			<th>Registro </th>
			<th>Tabla </th>
			<th>Campo</th>
			<th>Valor</th>
			<th>Fecha</th>
			<th>Acción</th>
	</tr>
	<?php
	$i = 0;
	foreach ($registros as $registro):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
	
		<td><?php echo $registro['Autor']['nombres']; ?>&nbsp;</td>
		<td><?php echo $registro['Registro']['apellido_paterno']." ".$registro['Registro']['apellido_materno'].', '.$registro['Registro']['nombres']; ?>&nbsp;</td>
		<td><?php echo mb_strtoupper($registro['HistorialCampo']['tabla'],"UTF-8"); ?>&nbsp;</td>
		<td><?php echo mb_strtoupper(str_replace("_"," ",$registro['HistorialCampo']['campo']),"UTF-8"); ?>&nbsp;</td>
		<td><?php echo $registro['HistorialCampo']['valor']; ?>&nbsp;</td>
		<td><?php echo str_replace(" ","&nbsp;",$registro['HistorialCampo']['created']); ?>&nbsp;</td>
		<td><?php echo $registro['HistorialCampo']['accion']; ?>&nbsp;</td>
	</tr>
<?php endforeach; ?>
	</table>
</div>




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

