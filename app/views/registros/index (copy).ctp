
<div class="registros index">
	<h2><?php __('Registros');?></h2>


<?php
echo $alaxosForm->create('Registro', array('controller' => 'registros', 'url' => $this->passedArgs));
?>

	<table cellpadding="0" cellspacing="0">
	<tr>
		
			<th><?php echo $this->Paginator->sort('nro_ficha');?></th>
			<th><?php echo $this->Paginator->sort('apellido_paterno');?></th>
			<th><?php echo $this->Paginator->sort('apellido_materno');?></th>
			<th><?php echo $this->Paginator->sort('nombres');?></th>
			<th><?php echo $this->Paginator->sort('DNI','dni');?></th>
			<th><?php echo $this->Paginator->sort('tipo_personal_id');?></th>
			<th><?php echo $this->Paginator->sort('organo_id');?></th>
			<th><?php echo $this->Paginator->sort('cargo_id');?></th>
			<th><?php echo $this->Paginator->sort('condicion_id');?></th>
			<th class="actions"><?php __('Acciones');?></th>
	</tr>

<tr class="searchHeader">

<td>
    <?php
    echo $this->AlaxosForm->filter_field('nro_ficha'); //-> print a text field
    ?>
</td>
<td>
    <?php
    echo $this->AlaxosForm->filter_field('apellido_paterno'); //-> print a from-to date field
    ?>
</td>
<td style="width:80px;">
    <?php
     echo $this->AlaxosForm->filter_field('apellido_materno'); //-> print a from-to date field
    ?>
</td>
<td>
    <?php
    echo $this->AlaxosForm->filter_field('nombres'); //-> print a text field
    ?>
</td>
<td style="width:80px;">
    <?php
    echo $this->AlaxosForm->filter_field('dni'); //-> print a from-to date field
    ?>
</td>
<td>
    <?php
    echo $this->AlaxosForm->filter_field('tipo_personal_id',array("type"=>"select","options"=>$tipo_personal_data)); //-> print a from-to date field
    ?>
</td>
<td>
    <?php
    echo $this->AlaxosForm->filter_field('organo_id',array("type"=>"select","options"=>$organo_data)); //-> print a from-to date field
    ?>
</td>
<td>
    <?php
    echo $this->AlaxosForm->filter_field('cargo_id',array("type"=>"select","options"=>$cargo_data)); //-> print a from-to date field
    ?>
</td>
<td>
    <?php
    echo $this->AlaxosForm->filter_field('condicion_id',array("type"=>"select","options"=>$condicion_data)); //-> print a from-to date field
    ?>
</td>
<td style="width:80px">
    <?php echo $this->AlaxosForm->end(__('Filtrar', true));?>
</td>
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
	
		<td><?php echo $registro['Registro']['nro_ficha']; ?>&nbsp;</td>
		<td><?php echo $registro['Registro']['apellido_paterno']; ?>&nbsp;</td>
		<td><?php echo $registro['Registro']['apellido_materno']; ?>&nbsp;</td>
		<td><?php echo $registro['Registro']['nombres']; ?>&nbsp;</td>
		<td><?php echo $registro['Registro']['dni']; ?>&nbsp;</td>
		<td>
			<?php echo $registro['TipoPersonal']['nombre'] ?>
		</td>
		<td>
			<?php echo $registro['Organo']['nombre'] ?>
			<?php //echo $this->Html->link($registro['Organo']['id'], array('controller' => 'organos', 'action' => 'view', $registro['Organo']['id'])); ?>
		</td>
		<td>
			<?php echo $registro['Cargo']['nombre'] ?>
		</td>
		<td>
			<?php echo $registro['Condicion']['nombre'] ?>
		</td>
		<td class="xactions" style="width:100px">
			<?php //echo $this->Html->link(__('Ver', true), array('action' => 'view', $registro['Registro']['id']),null,array("escape"=>false)); ?>
			<?php //echo $this->Html->link("<b class='icon_view'>&nbsp;</b>", array('action' => 'view', $registro['Registro']['id']),array("escape"=>false)); ?>
			<?php echo $this->Html->link("<b class='icon_view' title='Ver Ficha'>&nbsp;</b>","#",array("escape"=>false,"onclick"=>"f_view_reg(".$registro['Registro']['id'].")")); ?>
			<?php echo $this->Html->link("<b class='icon_edit' title='Editar'>&nbsp;</b>", array('action' => 'edit', $registro['Registro']['id']),array("escape"=>false)); ?>

			<?php echo $this->Html->link("<b class='icon_table' title='Historial'>&nbsp;</b>", array('action' => 'historial_list', $registro['Registro']['id']),array("escape"=>false,"target"=>"_blank")); ?>
			<?php echo $this->Html->link("<b class='icon_mov'  title='Movimientos'>&nbsp;</b>", array("controller"=>"movimientos",'action' => 'index', "?"=>array("registro_id"=>$registro['Registro']['id'])),array("escape"=>false,"target"=>"_blank")); ?>
			<?php //echo $this->Html->link(__('Editar', true), array('action' => 'edit', $registro['Registro']['id'])); ?>
			<?php ///echo $this->Html->link(__('Eliminar', true), array('action' => 'delete', $registro['Registro']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $registro['Registro']['id'])); ?>
			<?php //echo $this->Html->link("<img src='img/icon_edit.png' />", array('action' => 'delete', $registro['Registro']['id']),array("escape"=>false), sprintf(__('Esta seguro de querer eliminar # %s?', true), $registro['Registro']['id'])); ?>
		</td>

		<!--td>
			<?php //echo $alaxosHtml->get_yes_no($post['Post']['published']); ?>
		</td>
		<td>
			<?php //echo DateTool :: sql_to_date($post['Post']['created']); ?>
		</td>
		<td>
			<?php //echo DateTool :: sql_to_date($post['Post']['modified']); ?>
		</td-->

	</tr>
<?php endforeach; ?>
	</table>

</form>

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

