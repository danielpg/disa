<?php 
$depar_lists = array(
					"AMAZONAS","APURIMAC","AREQUIPA","AYACUCHO","CAJAMARCA","CALLAO","CUSCO","HUANCAVELICA","HUANUCO","ICA","JUNIN","LA LIBERTAD","LAMBAYEQUE",
					"LIMA","LORETO","MADRE DE DIOS","MOQUEGUA","PASCO","PIURA","PUNO","SAN MARTIN","TACNA","TUMBES","UCAYALI"
				);
$departamentos = array_combine($depar_lists ,$depar_lists ); ?>

<div style="height:15px;padding-top:10px">
	<span class="lbutton"><?php echo $this->Html->link(__('Regresar', true), array('action' => 'index')); ?></span>
</div>
<div class="registros form">
<?php  $this->Form->create('Registro', array('type' => 'file')); ?>
<form  id="RegistroAddForm" enctype="multipart/form-data" method="post" accept-charset="utf-8">
<style>
	fieldset div #RegistroGrupoOcupacionalId{width:200px}

	fieldset div #org2{width:200px}

fieldset div #RegistroAreaId,
fieldset div #org1,
fieldset div #org2,
fieldset div #org3,
fieldset div #org4,
fieldset div #RegistroNivelOcupacionalId,
fieldset div #RegistroCargoId,
fieldset div #RegistroCondicionId,
fieldset div #RegistroTipoPersonalId
{width:200px}
</style>
	<fieldset>
	<legend><?php __('Datos Personales'); ?></legend>
<div>



	<div style="float:left;width:300px">
	<?php	echo $this->Form->input('nro_ficha',array("label"=>"Nro CUS"));	?>
	<?php	echo $this->Form->input('nombres');	?>
	<?php	echo $this->Form->input('apellido_paterno');	?>
	<?php	echo $this->Form->input('apellido_materno');	?>
	<?php	echo $this->Form->input('dni',array("label"=>"DNI","style"=>"width:60px"));	?>
	<?php	echo $this->Form->input('fecha_nacimiento',array("minYear"=>(date("Y") - 80),"dateFormat"=>"DMY","maxYear"=>date("Y")));	?>

	<?php	echo $this->Form->input('lugar_nacimiento',array("options"=>$departamentos));?>

	<?php //	echo $this->Form->input('fecha_fallecimiento',array("minYear"=>"1900","dateFormat"=>"DMY","maxYear"=>date("Y")));	?>
	<?php	echo $this->Form->input('sexo',array("type"=>"select","options"=>array(1 => "Masculino",2 => "Femenino")));	?>
	<?php	echo $this->Form->input('estado_civil_id');	?>

	<div>
	<div style="float:left">
	<?php	echo $this->Form->input('sangre',array("label"=>"Grupo Sanguineo -","type"=>"select","options"=>array_cpval2key(array("A","B","AB","O"))));	?>
	</div>
	<div style="float:left">
	<?php	echo $this->Form->input('factor_rh',array("label"=>"Factor RH","type"=>"select","options"=>array_cpval2key(array('POSITIVO',"NEGATIVO"))));	?>
	</div>
	<div style="clear:both"></div>
	</div>

	<?php	
			foreach($campos as $campo){
				if($campo["Campo"]["estado"]==1){
					echo $this->Form->input($campo["Campo"]["original"],array("label"=>$campo["Campo"]["campo_alias"]));	
				}
			}
	?>

	<?php	//echo $this->Form->input('ruc');	?>
	</div>
	<div style="float:left;width:300px">
	
	<fieldset style="padding:5px"><legend>Domicilio</legend>

	<?php	echo $this->Form->input('list1',array("id"=>"list1","type"=>"select","label"=>"Departamento"));	?>
	<?php	echo $this->Form->input('list2',array("id"=>"list2","type"=>"select","label"=>"Provincia"));	?>
	<?php	echo $this->Form->input('list3',array("id"=>"list3","type"=>"select","label"=>"Distrito"));	?>

	<?php	echo $this->Form->input('domicilio',array("label"=>"Dirección"));	?>
	</fieldset>
	

	<?php	echo $this->Form->input('telefono');	?>
	<?php	echo $this->Form->input('celular');	?>
	<?php	echo $this->Form->input('email');	?>

	<?php	echo $this->Form->input('file',array("type"=>"file","label"=>"Foto","onchange"=>"readURL(this);"));	?>
	</div>


	<div style="float:left;width:200px">
	
		<div xstyle="width:150px;height:200px;border:1px solid lightgray">
		 <img id="fotoimgdiv" src="<?php echo Router::url("/img/spacer.gif"); ?>" alt="Foto" />
		</div>
			
	</div>



	<div class="cl"></div>
</div>
</fieldset>

<fieldset><legend>Datos Laborales</legend>

<div style="float:left;width:350px">
	<?php	//echo $this->Form->input('organo_id',array("label"=>"Entidad","options"=>$orglist));	?>

	<?php	
		$opt = array("id"=>"org1","type"=>"select","options"=>$direcciones,"label"=>"Entidad");
		// if(isset($this->data["Registro"]["vacante_id"])) $opt["disabled"] = "disabled";
		echo $this->Form->input('org1',$opt);	?>

	<?php	
		$opt = array("id"=>"org2",'xempty'=>true,"type"=>"select","options"=>$redes,"label"=>"Red");
		 //if(isset($this->data["Registro"]["vacante_id"])) $opt["disabled"] ="disabled";
		echo $this->Form->input('org2',$opt);	?>

	<div class="input select">
		<label for="RegistroAreaId">Micro Red</label>
		<select name="data[Registro][org3]" id="org3" <?php// if(isset($this->data["Registro"]["vacante_id"])) echo "disabled='disabled'" ?> >

		</select>
	</div>
	<div class="input select">
		<label for="RegistroAreaId">Establecimiento</label>
		<select name="data[Registro][org4]" id="org4"  <?php// if(isset($this->data["Registro"]["vacante_id"])) echo "disabled='disabled'" ?> >

		</select>
	</div>



	<div>
		<div style="float:left">
			<?php	echo $this->Form->input('area_id',array("label"=>"Oficina","readonly"=>"readonly"));	?>
		</div>
		<div style="float:left;padding-top:20px">
		 	<?php if(!isset($this->data["Registro"]["vacante_id"])): ?> 
			<span class="lbutton"><a href="#" onclick="return update_oficina();" >Seleccionar</a></span>
			<?php endif; ?>
		</div>
		<div style="clear:both"></div>
	</div>

	<?php	echo $this->Form->input('condicion_id',array("label"=>"Condición Laboral"));	?>

	<div>
		<div style="float:left">
			<?php	echo $this->Form->input('grupo_ocupacional_id',array("label"=>"Grupo Ocupacional"));	?>
		</div>
		<div style="float:left">

		</div>
		<div style="clear:both"></div>
	</div>


	<?php	echo $this->Form->input('nivel_ocupacional_id');	?>
	<?php	echo $this->Form->input('cargo_id');	?>


	<?php	echo $this->Form->input('regimen_id',array("label"=>"Regimen Pensionario","options"=>$regimens));	?>


	<?php	echo $this->Form->input('tipo_personal_id',array("label"=>"Estado Laboral"));	?>

	<?php	echo $this->Form->input('ingreso_lab_fecha',array("label"=>"Fecha de Ingreso","type"=>"date","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));	?>

	<?php	
	$pre = array("label"=>"Fecha de Nombramiento","minYear"=>"1950","dateFormat"=>"DMY","empty"=>true,"maxYear"=>date("Y"));
	if(empty($this->data["Registro"]["condicion_fecha"]))$pre["selected"] = " - -_";
	echo $this->Form->input('condicion_fecha',$pre);	
	?>


	<?php	//echo $this->Form->input('resolucion_fecha',array("type"=>"date","label"=>"Fecha de Resolución","minYear"=>"1950",'empty' => true,"dateFormat"=>"DMY","maxYear"=>date("Y")));	?>
	<?php	echo $this->Form->input('resolucion_nro',array("label"=>"Nro de Resolución","style"=>"width:200px"));	?>

	<?php	//echo $this->Form->input('resolucion_oficina',array("type"=>"date","label"=>"Fecha de Ingreso de Resolucion a Oficina","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));	?>

	<?php	echo $this->Form->input('archivo_nombra',array("label"=>"Resolución","type"=>"file"));	?>

	<?php	//echo $this->Form->input('regimen',array("label"=>"Regimen"));	?>

	<?php	echo $this->Form->input('pension_id',array("label"=>"Sistema Pensionario","options"=>$pensiones));	?>

	<?php	echo $this->Form->input('cese_fecha',array("label"=>"Fecha de Cese","type"=>"text","style"=>"width:100px","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));	?>
</div>
<div style="float:left;width:550px">

	<fieldset><legend>Nivel Educativo</legend>

		<?php	//echo $this->Form->input('especialidad',array("style"=>"width:200px","label"=>"Titulo"));	?>
		<?php	//echo $this->Form->input('grado',array("label"=>"Grado","type"=>"select","options"=>array_cpval2key(array("Bachiller","Master","Doctor"))));	?>
		<?php	//echo $this->Form->input('colegiatura',array("label"=>"Nro Colegiatura","style"=>"width:200px"));	?>
		<?php	//echo $this->Form->input('formacion',array("type"=>"select","label"=>"Formación Academica","options"=>array("UNIVERSITARIA" => "UNIVERSITARIA","TECNICA" => "TECNICA")));	?>

	<?php	echo $this->Form->input('formacion',array("type"=>"select","label"=>"Nivel Educativo","options"=>
				array("PRIMARIA"=>"PRIMARIA","SECUNDARIA"=>"SECUNDARIA","TECNICO COMPLETO"=>"TECNICO COMPLETO",
					"TECNICO INCOMPLETO"=>"TECNICO INCOMPLETO","UNIVERSITARIO COMPLETO" =>"UNIVERSITARIO COMPLETO",
					"UNIVERSITARIO INCOMPLETO"=> "UNIVERSITARIO INCOMPLETO")));	?>
		<?php	echo $this->Form->input('profesion_id',array("label"=>"Carrera Profesional"));	?>

		<?php	echo $this->Form->input('instituto_educativo',array("label"=>"Institución Educativa"));	?>
		<?php	echo $this->Form->input('fecha_titulo',array("type"=>"date","label"=>"Fecha de Titulación","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));	?>


	</fieldset>

	<fieldset style="width:"><legend>Otros Titulos / Grados</legend>

			<div style="height:15px;padding-bottom:5px">
			<span class="lbutton"><a href="#" onclick="return nuevo_titulo();" >Añadir Nuevo</a></span>
			</div>


		<table border=0  cellpadding=0 cellspacing=0 class="titulosgrid"> 
			<tr>
				<td>Grado</td>
				<td>Descripción</td>
				<td>Institución Educativa</td>
				<td>Colegiatura</td>		
				<td>Año</td>
		
				<td>Archivo</td>
			</tr>
			<?php for($ttt = 0; $ttt < 10 ; $ttt++){ ?>
			<tr id="rt_<?php echo $ttt ?>" <?php if(!isset($this->data["Titulo"][$ttt]))echo "style='display:none'" ?>>
				<td><?php echo $this->Form->input('Titulo.'.$ttt.'.grado',array("label"=>false,"type"=>"select","options"=>array_cpval2key(array("BACHILLER","TITULO","MAESTRIA","DOCTORADO","ESPECIALIDAD","OTROS"))));	?></td>
				<td><?php echo $this->Form->input('Titulo.'.$ttt.'.descripcion',array("label"=>false));	?></td>
				<td><?php echo $this->Form->input('Titulo.'.$ttt.'.instituto_educativo',array("label"=>false,"style"=>"width:170px"));	?></td>
					<td><?php echo $this->Form->input('Titulo.'.$ttt.'.colegiatura',array("label"=>false,"style"=>"width:70px"));	?></td>
				<td><?php echo $this->Form->input('Titulo.'.$ttt.'.fecha',array("label"=>false,"type"=>"date","dateFormat"=>"Y","minYear"=>(date("Y")-60),"maxYear"=>date("Y")));	?></td>
				<td><?php echo $this->Form->input('Titulo.'.$ttt.'.file',array("label"=>false,"type"=>"file"));	?></td>
			</tr>
			<?php } ?>
		</table>
	</fieldset>


	<fieldset><legend>Seguro Social</legend>
	<?php	echo $this->Form->input('carnet_seguro',array("label"=>"Seguro Social","style"=>"width:200px"));	?>
	<?php	//echo $this->Form->input('aseguradora',array("label"=>"Aseguradora","style"=>"width:200px"));	?>
	<?php	echo $this->Form->input('fecha_ipss',array("label"=>"Fecha de Inscripción Seguro Social","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));	?>
	<?php	//echo $this->Form->input('nro_hijos',array("label"=>"Nro de Hijos","style"=>"width:50px"));	?>
	</fieldset>

<div class="submit"><input type="submit" onclick="set_save_temp();" value="Guardar Temporalmente" /></div>

<div class="submit">
	<input type="submit" value="Grabar" onClick="return confirmAddR()"  /> 
	<span class="lbutton"><?php echo $this->Html->link(__('Regresar', true), array('action' => 'index')); ?></span>
</div>

</div>
<style>
.titulosgrid tr,
.titulosgrid td,
.titulosgrid td input{
margin:0;padding:0
}
.input{margin:0}
.main_container table tr td{padding:0}
</style>


<div style="clear:both;"></div>

<input type="hidden" name="save_temp" value="0" id="isavetemp" />

</fieldset>

</form>

</div>
<script LANGUAGE="JavaScript">
function complete_confirm(){
	$("#CRegistroNroFicha").html($("#RegistroNroFicha").val().toUpperCase());
	$("#CRegistroNombres").html($("#RegistroNombres").val().toUpperCase());
	$("#CRegistroApellidoPaterno").html($("#RegistroApellidoPaterno").val().toUpperCase());
	$("#CRegistroApellidoMaterno").html($("#RegistroApellidoMaterno").val().toUpperCase());
	$("#CRegistroDni").html($("#RegistroDni").val());

	$("#CRegistroFechaNacimiento").html($("#RegistroFechaNacimientoDay option:selected").text() + "/" + $("#RegistroFechaNacimientoMonth option:selected").text() + "/" +$("#RegistroFechaNacimientoYear option:selected").text() );
	$("#CRegistroSexo").html($("#RegistroSexo option:selected").text());
	$("#CRegistroEstadoCivilId").html($("#RegistroEstadoCivilId option:selected").text());
	$("#CRegistroSangre").html($("#RegistroSangre option:selected").text());
	$("#CRegistroFactorRh").html($("#RegistroFactorRh option:selected").text());

	$("#Clist1").html($("#list1 option:selected").text());
	$("#Clist2").html($("#list2 option:selected").text());
	$("#Clist3").html($("#list3 option:selected").text());
	$("#CRegistroDireccion").html($("#RegistroDireccion option:selected").text().toUpperCase());

	$("#CRegistroTelefono").html($("#RegistroTelefono").val());
	$("#CRegistroCelular").html($("#RegistroCelular").val());
	$("#CRegistroEmail").html($("#RegistroEmail").val().toUpperCase());


	$("#Corg2").html($("#org2 option:selected").text());
	$("#Corg3").html($("#org3 option:selected").text());
	$("#Corg4").html($("#org4 option:selected").text());
	$("#CRegistroAreaId").html($("#RegistroAreaId option:selected").text());
	$("#CRegistroGrupoOcupacionalId").html($("#RegistroGrupoOcupacionalId option:selected").text());
	$("#CRegistroNivelOcupacionalId").html($("#RegistroNivelOcupacionalId option:selected").text());
	$("#CRegistroCargoId").html($("#RegistroCargoId option:selected").text());
	$("#CRegistroCondicionId").html($("#RegistroCondicionId option:selected").text());
	$("#CRegistroTipoPersonalId").html($("#RegistroTipoPersonalId option:selected").text());

	$("#CRegistroIngresoLabFecha").html($("#RegistroIngresoLabFechaDay option:selected").text() + "/" + $("#RegistroIngresoLabFechaMonth option:selected").text() + "/" +$("#RegistroIngresoLabFechaYear option:selected").text() );
	$("#CRegistroCondicionFecha").html($("#RegistroCondicionFechaDay option:selected").text() + "/" + $("#RegistroCondicionFechaMonth option:selected").text() + "/" +$("#RegistroCondicionFechaYear option:selected").text() );
	$("#CRegistroResolucionNro").html($("#RegistroResolucionNro").val().toUpperCase());
	$("#CRegistroRegimen").html($("#RegistroRegimen").val().toUpperCase());
	$("#CRegistroFechaCese").html($("#RegistroFechaCese").val());


	$("#CRegistroFormacion").html($("#RegistroFormacion option:selected").text());
	$("#CRegistroProfesionId").html($("#RegistroProfesionId option:selected").text());
	$("#CRegistroInstitutoEducativo").html($("#RegistroInstitutoEducativo").val().toUpperCase());
	$("#CRegistroFechaTitulo").html($("#RegistroFechaTituloDay option:selected").text() + "/" + $("#RegistroFechaTituloMonth option:selected").text() + "/" +$("#RegistroFechaTituloYear option:selected").text() );

	$("#CRegistroCarnetSeguro").html($("#RegistroCarnetSeguro").val().toUpperCase());
	$("#CRegistroFechaIpss").html($("#RegistroFechaIpssDay option:selected").text() + "/" + $("#RegistroFechaIpssMonth option:selected").text() + "/" +$("#RegistroFechaIpssYear option:selected").text() );
	$("#CRegistroNroHijos").html($("#RegistroNroHijos").val());
	
}

function confirmAddR() 
{
	complete_confirm();

	$( "#dialog-confirm" ).dialog("open");
	return false;

		t = $("#RegistroCeseFecha").val();
		c = $("#RegistroCondicionId").val();
		tp = $("#RegistroTipoPersonalId").val();

		if(t == "00/00/0000" ){
				if(tp != 1){
					var agree=confirm("No ha definido una fecha de Cese Laboral, desea continuar de todos modos?");
					if (agree)
						return true;
					else
						return false;
								
				}
		}


		if(tp == 4 ){
				if(tp != "00/00/0000" && tp != ""){
					var agree=confirm("Ha seleccionado Reingreso, pero la fecha de Cese Laboral sigue activa, desea continuar de todos modos?");
					if (agree)
						return true;
					else
						return false;
								
				}
		}

		if(t != "0000-00-00" && t != "00/00/0000" ){
			if(t != "" ){
				if(tp == 1){
					var agree=confirm("Ha ingresado una Fecha de Cese Laboral, pero no ha cambiado la condicion laboral, desea continuar de todos modos?");
					if (agree)
						return true;
					else
						return false;
								
				}
			}
		}
}




</script>
<script type="text/javascript">

	function set_save_temp(){
		$("#isavetemp").val("1");
	}
</script>
<script>

/*
	$('#RegistroCarnetSeguro,#RegistroNombres,#RegistroApellidoPaterno,#RegistroApellidoMaterno').keyup(function(){
		this.value = this.value.toUpperCase();
	});*/

	$('#RegistroCeseFecha').datepicker({
		    showOn: "button",
    		buttonImage: "<?php echo Router::url("/img/calendar.gif") ?>",
     		buttonImageOnly: true,
		    changeMonth: true,
		    changeYear: true,
			yearRange: "<?php echo (date("Y") - 50) ?>:<?php echo date("Y") ?>"
	 });
	$("#RegistroCeseFecha").mask("99/99/9999");
	$("#RegistroDni").mask("99999999");

	$("#RegistroTelefono").mask("999-9999/999-9999");
	$("#RegistroCelular").mask("999999999/999999999");

    $("#list1").jCombo("<?php echo Router::url("/registros/ubigeos") ?>", { 
		<?php if(!empty($this->data["Registro"]["list1"]))echo "selected_value:".$this->data["Registro"]["list1"]; ?>
	} );
    $("#list2").jCombo("<?php echo Router::url("/registros/ubigeos") ?>?id=", { 		
		parent: "#list1" 
		<?php if(!empty($this->data["Registro"]["list2"]))echo ",selected_value:".$this->data["Registro"]["list2"]; ?>
		<?php if(!empty($this->data["Registro"]["list2"]))echo ",parent_value:".$this->data["Registro"]["list1"]; ?>
	});		
    $("#list3").jCombo("<?php echo Router::url("/registros/ubigeos") ?>?id=", { 	
		parent: "#list2" 	
		<?php if(!empty($this->data["Registro"]["list3"]))echo ",selected_value:".$this->data["Registro"]["list3"]; ?>
		<?php if(!empty($this->data["Registro"]["list3"]))echo ",parent_value:".$this->data["Registro"]["list2"]; ?>
	});
</script>

<script type="text/javascript">
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#fotoimgdiv').attr('src', e.target.result).width(150).height(200);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

    $("#org3").jCombo("<?php echo Router::url("/registros/combo_organos") ?>?id=", { 	
		parent: "#org2" 	
		<?php if(!empty($this->data["Registro"]["org3"]))echo ",selected_value:".$this->data["Registro"]["org3"]; ?>
		<?php if(!empty($this->data["Registro"]["org3"]))echo ",parent_value:".$this->data["Registro"]["org2"]; ?>
	});
    $("#org4").jCombo("<?php echo Router::url("/registros/combo_organos") ?>?id=", { 	
		parent: "#org3" 	
		<?php if(!empty($this->data["Registro"]["org4"]))echo ",selected_value:".$this->data["Registro"]["org4"]; ?>
		<?php if(!empty($this->data["Registro"]["org4"]))echo ",parent_value:".$this->data["Registro"]["org3"]; ?>	
	});

var rr = <?php echo isset($this->data["Titulo"]) ? count($this->data["Titulo"]) : 0 ?>;

function nuevo_titulo(){
	$("#rt_" + rr).show();
	rr = rr + 1;
	return false;
}

function update_oficina(){
	o4 = $("#org4").val();
	o3 = $("#org3").val();
	o2 = $("#org2").val();
	o1 = $("#org1").val();

	current_org = 0;

	if(o4 != 0){
		current_org = o4;
	} else if(o3 != 0){
		current_org = o3;
	}else if(o2 != 0){
		current_org = o2;
	}else if(o1 != 0){
		current_org = o1;
	}
	 $('#RegistroAreaId').removeAttr("readonly"); 
	 $('#RegistroAreaId').removeAttr("disabled"); 
	$("#RegistroAreaId").load('<?php echo Router::url("/registros/combo_oficinas"); ?>?id=' + current_org);
	
	return false;
}
</script>

<div id="dialog-confirm" style="display:none" title="Confirmar">
<fieldset>
	<legend>Datos Personales</legend>

<div>

<div style="float:left;width:300px">
	<div class="input text required"><label for="RegistroNroFicha">Nro Ficha</label>
	<span id="CRegistroNroFicha" /></span></div>	
	<div class="input text required"><label for="RegistroNombres">Nombres</label>
	<span id="CRegistroNombres" /></div>
	<div class="input text required"><label for="RegistroApellidoPaterno">Apellido Paterno</label>
	<span id="CRegistroApellidoPaterno" /><span></div>
	<div class="input text required"><label for="RegistroApellidoMaterno">Apellido Materno</label>
	<span id="CRegistroApellidoMaterno" /></span></div>
	<div class="input text required"><label for="RegistroDni">DNI</label>
	<span id="CRegistroDni" /></span></div>
	<div class="input date"><label for="RegistroFechaNacimientoMonth">Fecha Nacimiento</label>
	<span id="CRegistroFechaNacimiento"></span>
	</div>


	<div class="input select"><label for="RegistroSexo">Sexo</label><span id="CRegistroSexo"></span></div>
	<div class="input select"><label for="RegistroEstadoCivilId">Estado Civil</label><span id="CRegistroEstadoCivilId"></span></div>

	<div>
		<div style="float:left">
			<div class="input select"><label for="RegistroSangre">Grupo Sanguineo -</label><span id="CRegistroSangre"></span>
			</div>	
		</div>
		<div style="float:left">
			<div class="input select"><label for="RegistroFactorRh">Factor RH</label><span id="CRegistroFactorRh"></span>
			</div>	
		</div>
		<div style="clear:both"></div>
	</div>

</div>
<div style="float:left;width:300px">
	
	<fieldset style="padding:5px"><legend>Domicilio</legend>

		<div class="input select "><label for="list1">Departamento</label><span id="Clist1"></span>
		</div>	<div class="input select "><label for="list2">Provincia</label><span id="Clist2"></span></div>	
		<div class="input select "><label for="list3">Distrito</label><span id="Clist3"></spa</div>

		<div class="input text"><label for="RegistroDomicilio">Dirección</label>
		<span id="CRegistroDomicilio" /></span></div>	
	</fieldset>

	<div class="input text"><label for="RegistroTelefono">Telefono</label><span id="CRegistroTelefono" /></span></div>	
	<div class="input text"><label for="RegistroCelular">Celular</label><span id="CRegistroCelular" /></span></div>	
	<div class="input text"><label for="RegistroEmail">Email</label><span id="CRegistroEmail" /></span></div>

</div>

<div class="cl"></div>
</div>


</fieldset>

<fieldset><legend>Datos Laborales</legend>

<div>
<div style="float:left;width:350px">
	
	<div class="input select"><label for="org1">Entidad</label>
	<span>DISA - Lima Sur II</span></div>

	<div class="input select"><label for="org2">Red</label>
	<span id="Corg2">
	</span></div>

	<div class="input select">
		<label for="RegistroAreaId">Micro Red</label>
		<span id="Corg3"></span></div>


	<div class="input select">
		<label for="RegistroAreaId">Establecimiento</label>
		<span id="Corg4"></span></div>


	<div class="input select"><label for="RegistroAreaId">Oficina</label>
	<span id="CRegistroAreaId"></span></div>

	<div class="input select"><label for="RegistroGrupoOcupacionalId">Grupo Ocupacional</label>
	<span id="CRegistroGrupoOcupacionalId"></span>
	</div>	

	<div class="input select"><label for="RegistroNivelOcupacionalId">Nivel Ocupacional</label>
	<span id="RegistroNivelOcupacionalId"></span></div>	
	<div class="input select"><label for="RegistroCargoId">Cargo</label>
	<span id="CRegistroCargoId"></span>
	</div>

	<div class="input select"><label for="RegistroCondicionId">Ley Laboral</label>
	<span id="CRegistroCondicionId"></span></div>	

	<div class="input select"><label for="RegistroTipoPersonalId">Tipo Personal</label>
	<span id="CRegistroTipoPersonalId"></span>
	</div>

	<div class="input date"><label for="RegistroIngresoLabFechaMonth">Fecha de Ingreso</label>
	<span id="CRegistroIngresoLabFecha"></span></div>

	<div class="input text"><label for="RegistroResolucionNro">Nro de Resolución</label>
	<span id="CRegistroResolucionNro" /></span></div>
	
	<div class="input text"><label for="RegistroRegimen">Regimen</label><span id="CRegistroRegimen" /></span></div>
	<div class="input text"><label for="RegistroCeseFecha">Fecha de Cese</label><span id="CRegistroCeseFecha" /></span></div>
</div>
	
<div style="float:left;width:350px">
	<fieldset><legend>Nivel Educativo</legend>
		<div class="input select"><label for="RegistroFormacion">Titulo</label>
		<span id="CRegistroFormacion"></span></div>	
		<div class="input select"><label for="RegistroProfesionId">Profesión</label>
		<span id="CRegistroProfesionId"></span></div>

	</fieldset>
	<fieldset><legend>Seguro Social</legend>
		<div class="input text"><label for="RegistroCarnetSeguro">Seguro Social</label>
		<span id="CRegistroCarnetSeguro" /></span>
		</div>	
		<div class="input date"><label for="RegistroFechaIpssMonth">Fecha de Inscripción Seguro Social</label>
		<span id="CRegistroFechaIpss"></span></div>	
		<div class="input text"><label for="RegistroNroHijos">Nro de Hijos</label>
		<span id="CRegistroNroHijos" /> </span></div>	
	</fieldset>

</div>
<div style="clear:both;"></div>
<div>


</fieldset>


</div>

<style>
#dialog-confirm span {color:darkblue;font-weight:bold;font-size:12px}
</style>

<script type="text/javascript">

  $( "#dialog-confirm" ).dialog({
      resizable: false,
      height:640,
      width:840,
	  autoOpen: false,
      modal: true,
      buttons: {
        "Confirmar": function() {
			//document.RegistroAddForm.submit();
			document.getElementById("RegistroAddForm").submit();
          $( this ).dialog( "close" );
        },
        "Regresar": function() {
          $( this ).dialog( "close" );
        }
      }
    });

<?php if(isset($this->data["Registro"]["vacante_id"])): ?>

$( "#org1,#org2,#org3,#org4" ).attr("readonly","readonly");
<?php endif;?>

</script>
