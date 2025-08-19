<div class="registros index">
	<h2><?php __('Historial');?></h2>
<div style="height:15px;padding-top:10px">
<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>
</div>
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th>Autor </th>
			<th>Registro </th>
			<th>Fecha</th>
			<th class="actions"><?php __('Ver');?></th>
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
	
		<td><?php echo $registro['Autor']['apellido_paterno']." ".$registro['Autor']['apellido_materno'].", ".$registro['Autor']['nombres']; ?>&nbsp;</td>
		<td><?php echo $registro['Historial']['fullname']; ?>&nbsp;</td>
		<td><?php echo $registro['Historial']['created']; ?>&nbsp;</td>
		<td class="xactions">
			<?php echo $this->Html->link("<b class='icon_view'>&nbsp;</b>","#",array("escape"=>false,"onclick"=>"f_view_hist(".$registro['Historial']['id'].")")); ?>
		</td>
	</tr>
<?php endforeach; ?>
	</table>
</div>

