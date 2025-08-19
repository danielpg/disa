<?php $this->Paginator->options(array('url' =>array("?"=>$this->params['url_filtered']))); ?>

<div class="documentos index">
	<h2><?php __('Documentos');?></h2>
<span class="lbutton"><a href="<?php echo Router::url(array("controller"=>"registros","action"=>"index")); ?>" >Regresar</a></span>

<span class="lbutton"><?php echo $this->Html->link(__('Agregar Nuevo', true), array('action' => 'add',"?"=>$this->params['url_filtered'])); ?></span>


<?php
			foreach($cc_obligatorios as $id => $nombre){
				echo '<div class="box_warning">El siguiente documento no esta presente: '.$nombre.'</div>';
			}
?>

<?php
echo $alaxosForm->create('Documento', array('controller' => 'documentos','url' => $this->passedArgs));
?>


	<table class="#datatable" cellpadding="0" cellspacing="0">
	<tr>
	
			<th><?php echo $this->Paginator->sort('registro_id');?></th>
			<th><?php echo $this->Paginator->sort("Legajo",'cat_documento_id');?></th>
			<th><?php echo $this->Paginator->sort("Tipo",'tipo_documento_id');?></th>
			<th><?php echo $this->Paginator->sort('fecha');?></th>
			<th><?php echo $this->Paginator->sort('fecha_oficina');?></th>
			<th><?php echo $this->Paginator->sort("Nro Documento",'nro_ficha');?></th>
			<th><?php echo $this->Paginator->sort("Observaciones",'nombre');?></th>
			<th class="actions"><?php __('Acciones');?></th>
	</tr>
<tr>
	<td>
	&nbsp;
	<?php if(isset($this->params['url_filtered']["registro_id"])): ?>
	<?php    echo $this->AlaxosForm->filter_field('registro_id',array("type"=>"hidden","value"=>$this->params['url_filtered']["registro_id"]));     ?>
	<?php endif; ?>
	</td>
	<td><?php    echo $this->AlaxosForm->filter_field('cat_documento_id',array("type"=>"select","options"=>$cat_docs));     ?></td>
	<td><?php    //echo $this->AlaxosForm->filter_field('tipo_documento_id',array("type"=>"select","options"=>$tipo_docs));     ?></td>
	<td>&nbsp;</td>
	<td>&nbsp;</td>
	<td><?php    echo $this->AlaxosForm->filter_field('nro_ficha',array("type"=>"text"));     ?></td>
	<td>&nbsp;</td>
	<td>
		<span class="lbutton"><a href="#" onclick="limpiar_filtro_doc();">Limpiar</a></span> <span class="submit"><input type="submit" value="Filtrar" /></span>
	</td>

</tr>

	<?php
	$i = 0;
	foreach ($documentos as $documento):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
	
		<td><?php echo $documento['Registro']['apellido_paterno']." ".$documento['Registro']['apellido_materno'].", ".$documento['Registro']['nombres']; ?>&nbsp;</td>
		<td><?php echo $documento['CatDocumento']['nombre']; ?>&nbsp;</td>
		<td><?php echo $documento['TipoDocumento']['nombre']; ?>&nbsp;</td>
		<td><?php echo $documento['Documento']['fecha']; ?>&nbsp;</td>
		<td><?php echo $documento['Documento']['fecha_oficina']; ?>&nbsp;</td>
		<td><?php echo $documento['Documento']['nro_ficha']; ?>&nbsp;</td>
		<td><?php echo $documento['Documento']['nombre']; ?>&nbsp;</td>
		<td class="actions">
<div style="position:relative;top:8px">			
			<?php if(!empty($documento['Documento']['archivo'])): ?>	
			<a target="_blank" href="<?php echo $this->Html->filepath($documento['Documento'],"uploads","archivo") ?>">Archivo</a>
			<?php endif; ?>
			<?php //echo $this->Html->link(__('Ver', true), array('controller'=>"documentos",'action' => 'view', $documento['Documento']['id'],"?"=>$this->params['url_filtered'])); ?>
			<?php echo $this->Html->link(__('Editar', true), array('controller'=>"documentos",'action' => 'edit', $documento['Documento']['id'],"?"=>$this->params['url_filtered'])); ?>
			<?php echo $this->Html->link(__('Eliminar', true), array('controller'=>"documentos",'action' => 'delete', $documento['Documento']['id'],"?"=>$this->params['url_filtered']), null, sprintf(__('Esta seguro de querer eliminar ?', true), $documento['Documento']['id'])); ?>
</div>	
	</td>
	</tr>
<?php endforeach; ?>
	</table>
	<p>
	<?php
	echo $this->Paginator->counter(array(
	//'format' => __('Pagina %page% de %pages%, mostrando %current% filas de un total de %count%', true)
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

</form>

<script>
function limpiar_filtro_doc(){
	$("#DocumentoCatDocumentoId").val("");	
	$("#DocumentoNroFicha").val("");	

	return false;
}
</script>
