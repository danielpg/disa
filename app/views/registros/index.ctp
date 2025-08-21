<style>
.reg_filter table select{ width:148px }
.reg_filter select{width:145px}
#periodo_selects,#periodo_selects select{font-size:24px}
</style>

<div class="registros index">
	<h2><?php __('Registros');?></h2>

<?php
echo $alaxosForm->create('Registro', array('controller' => 'registros', 'url' => $this->passedArgs));
?>

	<div class="reg_filter" style="border:2px solid lightgray;border-radius:8px;">
		<table cellpadding=0 cellspacing=0 border=0><tr><td>
			<select name="list0" id="list0"><option>DISA II LIMA SUR</option></select> 
			<select name="list1" id="list1"></select> 
			<select name="list2" id="list2"></select>
			<select name="list3" id="list3"></select>
			<select name="list4" id="list4"></select>
		</td></tr></table>
	</div>

	<table>
		<tr>
			<td>Ap. Paterno</td>
			<td> <?php    echo $this->AlaxosForm->filter_field('apellido_paterno');    ?></td>
			<td>Sistema Pensionario</td>
			<td><?php    echo $this->AlaxosForm->filter_field('pension_id',array("type"=>"select","options"=>$pension_data));     ?></td>
			<td>Tipo Personal</td>
			<td>  <?php    echo $this->AlaxosForm->filter_field('tipo_personal_id',array("type"=>"select","options"=>$tipo_personal_data));     ?></td>
		</tr>
		<tr>
			<td>Ap. Materno</td>
			<td><?php     echo $this->AlaxosForm->filter_field('apellido_materno');     ?></td>
			<td>Regimen Pensionario</td>
			<td><?php    echo $this->AlaxosForm->filter_field('regimen_id',array("type"=>"select","options"=>$regimen_data));     ?></td>
			<td>Cargo</td>
			<td><?php    echo $this->AlaxosForm->filter_field('cargo_id',array("type"=>"select","options"=>$cargo_data));     ?></td>
		</tr>
		<tr>
			<td>Nombre</td>
			<td><?php    echo $this->AlaxosForm->filter_field('nombres');    ?></td>
			<td>Seguro Social</td>
			<td><?php    echo $this->AlaxosForm->filter_field('carnet_seguro');    ?></td>
			<td>Ley Laboral</td>
			<td><?php    echo $this->AlaxosForm->filter_field('condicion_id',array("type"=>"select","options"=>$condicion_data));     ?></td>
		</tr>
		<tr>
			<td>DNI</td>
			<td><?php    echo $this->AlaxosForm->filter_field('dni');     ?></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
		<tr>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td align="right"><span class="lbutton"><a href="#" onclick="limpiar_filtro();">Limpiar</a></span> <span class="submit"><input type="submit" value="Filtrar" /></span></td>
		</tr>
	</table>

</div>
	
<!--    <?php    echo $this->AlaxosForm->filter_field('nro_ficha');    ?>
	<div style="display:none">
    <?php	echo $this->AlaxosForm->filter_field('organo_id',array("type"=>"select","options"=>array($this->params["data"]["Registro"]["organo_id"] =>1)));     ?>
	</div>	


<div style="margin-top:8px"> </div>
-->

	<table cellpadding="0" cellspacing="0">
		<tr>
			
				<th><?php echo $this->Paginator->sort("Nro CUS",'nro_ficha');?></th>
				<th><?php echo $this->Paginator->sort('apellido_paterno');?></th>
				<th><?php echo $this->Paginator->sort('apellido_materno');?></th>
				<th><?php echo $this->Paginator->sort('nombres');?></th>
				<th><?php echo $this->Paginator->sort('DNI','dni');?></th>
				<th><?php echo $this->Paginator->sort('tipo_personal_id');?></th>
				<th><?php echo $this->Paginator->sort("Entidad",'organo_id');?></th>
				<th><?php echo $this->Paginator->sort('cargo_id');?></th>
				<th><?php echo $this->Paginator->sort("Ley Laboral",'condicion_id');?></th>
				<th class="actions"><?php __('Acciones');?></th>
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

				<?php echo $this->Html->link("<b class='icon_table' title='Historial'>&nbsp;</b>", array('action' => 'historial_campo', $registro['Registro']['id']),array("escape"=>false,"xtarget"=>"_blank")); ?>
				<?php echo $this->Html->link("<b class='icon_mov'  title='Movimientos'>&nbsp;</b>", array("controller"=>"movimientos",'action' => 'index', "?"=>array("registro_id"=>$registro['Registro']['id'])),array("escape"=>false,"xtarget"=>"_blank")); ?>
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
		?>	
	</p>

	<div class="paging">
		<?php echo $this->Paginator->prev('<< ' . __('atras', true), array(), null, array('class'=>'disabled'));?>
	 | 	<?php echo $this->Paginator->numbers();?>
 |
		<?php echo $this->Paginator->next(__('siguiente', true) . ' >>', array(), null, array('class' => 'disabled'));?>
	</div>

</div>



<script>
    $("#list1").jCombo("<?php echo Router::url("/registros/combo_organos") ?>?id=<?php echo Credentials::get("__credentials.Registro.organo_id") ?>", { 
		<?php if(!empty($this->params["form"]["list1"]))echo "selected_value:".$this->params["form"]["list1"]; ?>
	} );
    $("#list2").jCombo("<?php echo Router::url("/registros/combo_organos") ?>?id=", { 		
		parent: "#list1" 
		<?php if(!empty($this->params["form"]["list2"]))echo ",selected_value:".$this->params["form"]["list2"]; ?>
		<?php if(!empty($this->params["form"]["list2"]))echo ",parent_value:".$this->params["form"]["list1"]; ?>
	});		
    $("#list3").jCombo("<?php echo Router::url("/registros/combo_organos") ?>?id=", { 	
		parent: "#list2" 	
		<?php if(!empty($this->params["form"]["list3"]))echo ",selected_value:".$this->params["form"]["list3"]; ?>
		<?php if(!empty($this->params["form"]["list3"]))echo ",parent_value:".$this->params["form"]["list2"]; ?>
	});
    $("#list4").jCombo("<?php echo Router::url("/registros/combo_organos") ?>?id=", { 	
		parent: "#list3" 	
		<?php if(!empty($this->params["form"]["list4"]))echo ",selected_value:".$this->params["form"]["list4"]; ?>
		<?php if(!empty($this->params["form"]["list4"]))echo ",parent_value:".$this->params["form"]["list3"]; ?>	
	});
/*    $("#list5").jCombo("<?php echo Router::url("/registros/combo_organos") ?>?id=", { 	
		parent: "#list4" 
		<?php if(!empty($this->params["form"]["list5"]))echo ",selected_value:".$this->params["form"]["list5"]; ?>
		<?php if(!empty($this->params["form"]["list5"]))echo ",parent_value:".$this->params["form"]["list4"]; ?>	

	});
*/
  /*  $("#list3").jCombo("/disa/registros/combo_organos?id=", { 
					parent: "#list2", 
					parent_value: '178', 
					selected_value: "5"

				});*/


function limpiar_filtro(){
	$("#RegistroNroFicha").val("");	
	$("#RegistroApellidoPaterno").val("");	
	$("#RegistroApellidoMaterno").val("");	
	$("#RegistroNombres").val("");
	$("#RegistroDni").val("");		

	$("#RegistroTipoPersonalId").val("");
	$("#RegistroCargoId").val("");
	$("#RegistroCondicionId").val("");

	$("#RegistroPensionId").val("");
	$("#RegistroRegimenId").val("");
	$("#RegistroCarnetSeguro").val("");

	$("#list1").val("");
	$("#list2").val("");
	$("#list3").val("");
	$("#list4").val("");
	return false;
}
</script>

