<?php  //$this->Paginator->options(array('url' =>array("?"=>$this->params['url_filtered']))); ?>
<style>
.reg_filter table select{ width:148px }
</style>
<div class="movimientos index">
	<h2><?php __('Plazas Cubiertas');?></h2>


<!--span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span-->

<form method="post">
<div class="reg_filter" style="border:2px solid lightgray;border-radius:8px;">
	<table cellpadding=0 cellspacing=0 border=0><tr><td>
	 <select name="list0" id="list0"><option>DISA II LIMA SUR</option></select> 
	 <select name="list1" id="list1"></select> 
	 <select name="list2" id="list2"></select>
	 <select name="list3" id="list3"></select>
	 <select name="list4" id="list4"></select>
	</td><td>
	  <span class="submit"><input type="submit" value="Filtrar" /></span>
	</td></tr></table>
</div>
</form>

	<table cellpadding="0" cellspacing="0">
	<tr>
			<th>Entidad<?php //echo $this->Paginator->sort('organo_id');?></th>
			<th>Oficina<?php //echo $this->Paginator->sort('area_id');?></th>
			<th>Fecha de Vacancia<?php //echo $this->Paginator->sort("Fecha",'created');?></th>
			<th>Estuvo ocupado por</th>
			<th>Ocupado por</th>
			<th>Fecha de Reemplazo</th>
	</tr>
	<?php
	$i = 0;
	foreach ($vacantes as $movimiento):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td>
			<?php echo $movimiento['Organo']['nombre'];//echo $this->Html->link($movimiento['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $movimiento['Organo']['id'])); ?>
		</td>
		<td>
			<?php echo $movimiento['Area']['nombre'];// echo $this->Html->link($movimiento['Cargo']['nombre'], array('controller' => 'cargos', 'action' => 'view', $movimiento['Cargo']['id'])); ?>
		</td>
		<td>
			<?php echo $movimiento['Vacante']['created'];//echo $this->Html->link($movimiento['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $movimiento['Organo']['id'])); ?>
		</td>
		<td>
			<?php echo $this->Html->link($movimiento['Registro']['apellido_paterno']." ".$movimiento['Registro']['apellido_materno'].', '.$movimiento['Registro']['nombres'],"#",array("escape"=>false,"onclick"=>"f_view_reg(".$movimiento['Registro']['id'].")")); ?>
			<?php //echo $movimiento['Registro']['apellido_paterno']." ".$movimiento['Registro']['apellido_materno'].', '.$movimiento['Registro']['nombres'];//echo $this->Html->link($movimiento['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $movimiento['Organo']['id'])); ?>
		</td>
		<td>
			<?php if(!empty($movimiento['Vacante']["ingresante_id"]))echo $movimiento['Entrante']['apellido_paterno']." ".$movimiento['Entrante']['apellido_materno'].', '.$movimiento['Entrante']['nombres'];//echo $this->Html->link($movimiento['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $movimiento['Organo']['id'])); ?>
		</td>
		<td>
			<?php echo $movimiento['Vacante']['fecha_reemplazo'];//echo $this->Html->link($movimiento['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $movimiento['Organo']['id'])); ?>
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

	<div class="paging">
		<?php //echo $this->Paginator->prev('<< ' . __('previous', true), array(), null, array('class'=>'disabled'));?>
	 | 	<?php //echo $this->Paginator->numbers();?>
 |
		<?php // echo $this->Paginator->next(__('next', true) . ' >>', array(), null, array('class' => 'disabled'));?>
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
 /*   $("#list5").jCombo("<?php echo Router::url("/registros/combo_organos") ?>?id=", { 	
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
</script>


