<style>
.reg_filter table select{ width:148px }
</style>

<div class="registros index">
	<h2>Reporte: <?php echo $report_title ?></h2>

<?php
echo $alaxosForm->create('Registro', array('controller' => 'registros', 'url' => $this->passedArgs));
?>

<style>
#periodo_selects,#periodo_selects select{font-size:24px}
</style>

<table xid="periodo_selects"><tr><td valign="top">

	<table>
<tr><td>Red</td><td>	 <select name="list0" id="list0"><option>DISA II LIMA SUR</option></select> <br>    </td></tr>
<tr><td>SubRed</td><td>	 <select name="list1" id="list1"></select> <br> </td></tr>
<tr><td></td><td>	 <select name="list2" id="list2"></select><br> </td></tr>
<tr><td>MicroRed</td><td>	 <select name="list3" id="list3"></select><br> </td></tr>
<tr><td>Establecimiento</td><td>	 <select name="list4" id="list4"></select> </td></tr>
	</td></tr></table>

</td><td valign="top">

<table>
	<tr>
		<td>Fecha de Inicio</td>
		<td> <?php    echo $this->AlaxosForm->filter_field('apellido_paterno');    ?></td>
	</tr>
	<tr>
		<td>Fecha de Fin</td>
		<td> <?php    echo $this->AlaxosForm->filter_field('apellido_paterno');    ?></td>
	</tr>
	<tr><td>&nbsp;</td><td>&nbsp;</td></tr>
	<tr><td>&nbsp;</td><td>&nbsp;</td></tr>
	<tr>
		<td></td>
		<td align="right"><span class="lbutton"><a href="#" onclick="limpiar_filtro();">Limpiar</a></span> <span class="submit"><input type="submit" value="Buscar" /></span></td>
	</tr>
</table>

</td></tr></table>
	
<!--    <?php    echo $this->AlaxosForm->filter_field('nro_ficha');    ?>
	<div style="display:none">
    <?php	echo $this->AlaxosForm->filter_field('organo_id',array("type"=>"select","options"=>array($this->params["data"]["Registro"]["organo_id"] =>1)));     ?>
	</div>	


<div style="margin-top:8px"> </div>
-->




</form>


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

