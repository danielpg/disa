<?php $this->Paginator->options(array('url' =>array("?"=>$this->params['url_filtered']))); ?>
<div class="movimientos index">
	<h2><?php __('Desplazamiento de Personal');?></h2>

<?php
/*	if($this->params["url"]["registro_id"]){
		$item = ClassRegistry::getObject("controller")->Registro->find("first",array("conditions"=>array("Registro.id"=>$this->params["url"]["registro_id"])));
		echo "<div class='topnombre'>NOMBRE: ".$item["Registro"]["apellido_paterno"]." ".$item["Registro"]["apellido_materno"].", ".$item["Registro"]["nombres"];
		echo "<br>DNI: ".$item["Registro"]["dni"]."</div><br>";
	}*/
?>

<span class="lbutton"><a href="<?php echo Router::url(array("controller"=>"registros","action"=>"index")); ?>" >Regresar</a></span>

<span class="lbutton"><?php echo $this->Html->link(__('Agregar Nuevo', true), array('action' => 'add',"?"=>$this->params['url_filtered'])); ?></span>

	<table cellpadding="0" cellspacing="0">
	<tr>
			<th>Legajo<?php // echo $this->Paginator->sort('registro_id');?></th>
			<th>De la Entidad<?php // echo $this->Paginator->sort('organo_id');?></th>
			<th>Hacia Entidad<?php // echo $this->Paginator->sort('organo_id');?></th>

			<th>Estado Laboral</th>
			<th>Tipo de Movimiento</th>
			<th>Tipo de Desplazamiento</th>
			<th>Nro Documento</th>
			<th>Fecha Doc</th>
			<th>Fecha Recepción</th>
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
			<?php echo $movimiento['OrganoInicial']['nombre'];//echo $this->Html->link($movimiento['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $movimiento['Organo']['id'])); ?>
		</td>
		<td>
			<?php echo (empty($movimiento['Movimiento']['hacia_entidad']) ? $movimiento['Organo']['nombre']: $movimiento['Movimiento']['hacia_entidad']); ?>
		</td>
		<td>
			<?php echo $movimiento['TipoPersonal']['nombre'];//echo $this->Html->link($movimiento['Condicion']['nombre'], array('controller' => 'condicions', 'action' => 'view', $movimiento['Condicion']['id'])); ?>
		</td>
		<td>
			<?php echo $movimiento['TipoMovimiento']['nombre']; ?>
		</td>
		<td>
			<?php echo $tipo_desplazamientos[$movimiento['Movimiento']['tipo_desplazamiento_id']]; ?>
		</td>
		<td><?php echo $movimiento['Movimiento']['nro_documento']; ?>&nbsp;</td>
		<td><?php echo $movimiento['Movimiento']['fecha_doc']; ?>&nbsp;</td>
		<td><?php echo $movimiento['Movimiento']['fecha_oficina']; ?>&nbsp;</td>

		<td class="actions">
			<?php if(!empty($movimiento['Movimiento']['archivo'])): ?>	
			<div style="height:24px"><a target="_blank" href="<?php echo $this->Html->filepath($movimiento['Movimiento'],"uploads","archivo") ?>">Archivo</a></div>
			<?php endif; ?>
			<?php //echo $this->Html->link(__('View', true), array('action' => 'view', $movimiento['Movimiento']['id'],"?"=>$this->params['url_filtered'])); ?>
			<?php echo $this->Html->link(__('Editar', true), array('action' => 'edit', $movimiento['Movimiento']['id'],"?"=>$this->params['url_filtered'])); ?>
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

