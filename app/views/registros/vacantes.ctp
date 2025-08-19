<div id="dialog-confirm" style="display:none" title="Ingresar Reemplazo">
	<form method="post" action="<?php echo Router::url("/registros/registro_to_vacante") ?>">
	<div class="input text"><label for="FormRegistroName">Empleado</label>
		<input name="data[Documento][registro_name]" type="text" id="FormVacanteName" />
	</div>
	<input type="hidden" name="data[registro_id]" id="FormRegistroId" />
	<input type="hidden" name="data[vacante_id]" id="ingtemp" value="0" />
	<input type="submit" value="Activar Reemplazo" />
	</form>
</div>


<?php  //$this->Paginator->options(array('url' =>array("?"=>$this->params['url_filtered']))); ?>
<style>
	.reg_filter table select{ width:148px }
</style>
<div class="movimientos index">
	<h2><?php __('Plazas Vacantes');?></h2>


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
			<th class="actions"> &nbsp;</th>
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
		<td class="actions">
			<?php //if($movimiento['Vacante']['completado'] != 1)echo $this->Html->link(__('Ingresar Reemplazo', true), array('action' => 'add', "?"=>array("vacante_id"=>$movimiento['Vacante']["id"]))); ?>

			<a href="#" onclick="return click_in_reemplazo(<?php echo $movimiento['Vacante']['id'] ?>);">Ingresar Reemplazo</a>
			<?php //echo $this->Html->link(__('Edit', true), array('action' => 'edit', $movimiento['Vacante']['id'],"?"=>$this->params['url_filtered'])); ?>
			<?php if($movimiento['Vacante']['completado'] != 1)echo $this->Html->link(__('Eliminar', true), array('action' => 'delete_vacante', $movimiento['Vacante']['id'],"?"=>$this->params['url_filtered']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $movimiento['Vacante']['id'])); ?>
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

 // $(function() {
    $( "#dialog-confirm" ).dialog({
      resizable: false,
      height:340,
      width:440,
	autoOpen: false,
      modal: true,
      buttons: {
        "Ingresar Nuevo": function() {
		   window.location = "<?php echo Router::url("/registros/add"); ?>?vacante_id=" + $("#ingtemp").val();
          $( this ).dialog( "close" );
        },
        "Cancelar": function() {
          $( this ).dialog( "close" );
        }
      }
    });
  //});

function click_in_reemplazo(id){
	$("#FormRegistroId").val(0);
	$("#FormRegistroName").val("");
	$("#ingtemp").val(id);
	$( "#dialog-confirm" ).dialog("open");
	return false;
}


    $( "#FormVacanteName" ).autocomplete({
      minLength: 0,
      source: "<?php echo Router::url('/registros/activo_autocomplete') ?>",
      focus: function( event, ui ) {
        $( "#FormVacanteName" ).val( ui.item.fullname );
        return false;
      },
      select: function( event, ui ) {
        $( "#FormVacanteName" ).val( ui.item.fullname );
        $( "#FormRegistroId" ).val( ui.item.id );
        return false;
      },
       change: function( event, ui ) {
              if ( !ui.item ){
       			 $( "#FormVacanteName" ).val("" );
       			 $( "#FormRegistroId" ).val( "" );
				// $( "#check" ).val( "");
                //return removeIfInvalid( this );
			}
       }
    })
    .data( "autocomplete" )._renderItem = function( ul, item ) {
      return $( "<li>" )
        .data( "item.autocomplete", item )
        .append( "<a>" + item.fullname + "</a>" )
        .appendTo( ul );
    };

</script>


