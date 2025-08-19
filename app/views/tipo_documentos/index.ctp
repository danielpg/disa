<div class="tipoDocumentos index">
	<h2><?php __('Tipo de Documentos');?></h2>
<span class="lbutton"><?php echo $this->Html->link(__('Agregar Nuevo', true), array('action' => 'add')); ?></span>


<?php
echo $alaxosForm->create('TipoDocumento', array('controller' => 'tipo_documentos', 'url' => $this->passedArgs));
?>

	<table cellpadding="0" cellspacing="0">
	<tr>
			<th>Legajo</th>
			<th><?php echo $this->Paginator->sort('nombre');?></th>
			<th><?php echo $this->Paginator->sort('obligatorio');?></th>
			<th class="actions"><?php __('Acciones');?></th>
	</tr>
	<tr>
			<td><?php
    echo str_replace('value=""><','value="">-- Seleccione --<',$this->AlaxosForm->filter_field('cat_documento_id',array("type"=>"select","options"=>$cats)));
    ?></td>
			<td><?php
    echo $this->AlaxosForm->filter_field('nombre'); //-> print a text field
    ?></td>
			<td>&nbsp;</td>
			<td>		
			 <span class="submit"><input type="submit" value="Filtrar" /></span>


			<div style="margin-top:8px"> <span class="lbutton"><a href="#" onclick="limpiar_filtro();">Limpiar</a></span></div>


		</td></td>
	</tr>
	<?php
	$i = 0;
	foreach ($tipoDocumentos as $tipoDocumento):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td><?php echo $tipoDocumento['CatDocumento']['nombre']; ?>&nbsp;</td>
		<td><?php echo $tipoDocumento['TipoDocumento']['nombre']; ?>&nbsp;</td>
		<td><?php echo ($tipoDocumento['TipoDocumento']['obligatorio']?"Si":"No"); ?>&nbsp;</td>
		<td class="actions">
			<?php echo $this->Html->link(__('Editar', true), array('action' => 'edit', $tipoDocumento['TipoDocumento']['id'])); ?>
			<?php echo $this->Html->link(__('Eliminar', true), array('action' => 'delete', $tipoDocumento['TipoDocumento']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $tipoDocumento['TipoDocumento']['id'])); ?>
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
		<li><?php echo $this->Html->link(__('Nuevo Tipo Documento', true), array('action' => 'add')); ?></li>
	</ul>
</div>

<script type="text/javascript">
function limpiar_filtro(){
	$("#TipoDocumentoCatDocumentoId").val("");	
	$("#TipoDocumentoNombre").val("");	

	return false;
}
</script>

