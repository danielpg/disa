<?php 
$depar_lists = array(
					"AMAZONAS","APURIMAC","AREQUIPA","AYACUCHO","CAJAMARCA","CALLAO","CUSCO","HUANCAVELICA","HUANUCO","ICA","JUNIN","LA LIBERTAD","LAMBAYEQUE",
					"LIMA","LORETO","MADRE DE DIOS","MOQUEGUA","PASCO","PIURA","PUNO","SAN MARTIN","TACNA","TUMBES","UCAYALI"
				);
$departamentos = array_combine($depar_lists ,$depar_lists ); ?>
<div style="height:15px;padding-top:10px">
<span class="lbutton"><a href="<?php echo Router::url(array("action"=>"index")); ?>" >Regresar</a></span>
</div>

<div class="registros form">


<style>
fieldset div #RegistroGrupoOcupacionalId{width:200px}

fieldset div #RegistroAreaId,
fieldset div #org1,
fieldset div #org2,
fieldset div #org3,
fieldset div #org4,
fieldset div #RegistroNivelOcupacionalId,
fieldset div #RegistroCargoId,
fieldset div #RegistroCondicionId,
fieldset div #RegistroTipoPersonalId,
fieldset div #RegistroRegimenId
{width:200px}
</style>

<div  id="tabs" class="registros view ctabs">
 <ul>
    <li><a href="#tabs-1">Datos Personales</a></li>
    <li><a href="#tabs-2">Datos Laborales</a></li>
    <li><a href="#tabs-3">Derechohabientes</a></li>
    <li><a href="#tabs-4">Desempeño</a></li>
    <li><a href="#tabs-5">Capacitaciones</a></li>
    <li><a href="#tabs-6">Documentos</a></li>
</ul>
<?php echo $this->Form->create('Registro', array('type' => 'file'));?>
<div id="tabs-1">

	<fieldset>
	<legend><?php __('Datos Personales'); ?></legend>
<div>

	<div class="topnombre">
		NOMBRE: <?php echo $this->data["Registro"]["apellido_paterno"]." ".$this->data["Registro"]["apellido_materno"].", ".$this->data["Registro"]["nombres"]  ?>
		<br>DNI: <?php echo $this->data["Registro"]["dni"] ?>
	</div>
	<?php	echo $this->Form->input('id');	?>

	<div style="float:left;width:300px">
	<?php	echo $this->Form->input('nro_ficha',array("label"=>"Nro CUS"));	?>
	<?php	echo $this->Form->input('nombres');	?>
	<?php	echo $this->Form->input('apellido_paterno');	?>
	<?php	echo $this->Form->input('apellido_materno');	?>
	<?php	echo $this->Form->input('dni',array("label"=>"DNI","style"=>"width:60px"));	?>
	<?php	echo $this->Form->input('fecha_nacimiento',array("minYear"=>(date("Y") - 80),"dateFormat"=>"DMY","maxYear"=>date("Y")));	?>

	<?php	echo $this->Form->input('lugar_nacimiento',array("options"=>$departamentos));?>
	<?php //echo $this->Form->input('fecha_fallecimiento',array("minYear"=>"1900","dateFormat"=>"DMY","maxYear"=>date("Y")));	?>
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
		 <img id="fotoimgdiv" src="<?php echo (!empty($this->data['Registro']["foto"]) ? $html->data2img($this->data['Registro'],"uploads","foto") : Router::url("/img/spacer.gif")); ?>" alt="Foto" />
		</div>
			
	</div>
	<div class="cl"></div>
	<div class="submit">
		<input type="submit" value="Guardar" />
		<span class="lbutton"><?php echo $this->Html->link(__('Regresar', true), array('action' => 'index')); ?></span>
	</div>
</div>
</fieldset>

</div>

<div id="tabs-2">



<fieldset><legend>Datos Laborales</legend>

	<div class="topnombre">
		NOMBRE: <?php echo $this->data["Registro"]["apellido_paterno"]." ".$this->data["Registro"]["apellido_materno"].", ".$this->data["Registro"]["nombres"]  ?>
		<br>DNI: <?php echo $this->data["Registro"]["dni"] ?>
	</div>

	<div style="float:left;width:350px">
		<?php	//echo $this->Form->input('organo_id',array("label"=>"Entidad","options"=>$orglist));	?>

		<?php	echo $this->Form->input('org1',array("id"=>"org1","type"=>"select","options"=>$direcciones,"label"=>"Entidad"));	?>
		<?php	echo $this->Form->input('org2',array("id"=>"org2",'xempty'=>true,"type"=>"select","options"=>$redes,"label"=>"Red"));	?>

		<div class="input select">
			<label for="RegistroAreaId">Micro Red</label>
			<select name="data[Registro][org3]" id="org3">

			</select>
		</div>
		<div class="input select">
			<label for="RegistroAreaId">Establecimiento</label>
			<select name="data[Registro][org4]" id="org4">

			</select>
		</div>

		<div>
			<div style="float:left">
				<?php	echo $this->Form->input('area_id',array("label"=>"Oficina"));	?>
			</div>
			<div style="float:left;padding-top:20px">
				<span class="lbutton"><a href="#" onclick="return update_oficina();" >Actualizar</a></span>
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

		<?php	//echo $this->Form->input('archivo_nombramiento',array("label"=>"Resolución","type"=>"file"));	?>
		<?php	echo $this->Form->input('archivo_nombra',array("label"=>"Resolución","type"=>"file"));	?>
		<?php	//echo $this->Form->input('regimen',array("label"=>"Regimen"));	?>


		<?php	echo $this->Form->input('pension_id',array("label"=>"Sistema Pensionario","options"=>$pensiones));	?>

		<?php	echo $this->Form->input('cese_fecha',array("readonly"=>"readonly","label"=>"Fecha de Cese","type"=>"text","style"=>"width:100px","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));	?>
		<?php	//echo $this->Form->input('cese_fecha',array("label"=>"Fecha de Ingreso","type"=>"date","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));	?>
	</div>
	<div style="float:left;width:540px">

		<fieldset><legend>Nivel Educativo</legend>

		<?php	//echo $this->Form->input('especialidad',array("style"=>"width:200px","label"=>"Titulo"));	?>
		<?php	//echo $this->Form->input('grado',array("label"=>"Grado","type"=>"select","options"=>array_cpval2key(array("Bachiller","Master","Doctor"))));	?>
		<?php	//echo $this->Form->input('colegiatura',array("label"=>"Nro Colegiatura","style"=>"width:200px"));	?>
		<?php	//echo $this->Form->input('formacion',array("type"=>"select","label"=>"Formación Academica","options"=>array("UNIVERSITARIA" => "UNIVERSITARIA","TECNICA" => "TECNICA")));	?>

		<?php	echo $this->Form->input('formacion',array("type"=>"select","label"=>"Nivel Educativo","options"=>$formaciones));	?>
		<?php	echo $this->Form->input('profesion_id',array("label"=>"Carrera Profesional"));	?>
		<?php	echo $this->Form->input('instituto_educativo',array("label"=>"Institución Educativa"));	?>
		<?php	echo $this->Form->input('fecha_titulo',array("type"=>"date","label"=>"Fecha de Titulación","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));	?>


		<?php	echo $this->Form->input('especialidad_medica_id',array("type"=>"select","label"=>"Especialidad Medica","options"=>$espmedicas));	?>
		<?php	echo $this->Form->input('especialidad_archivo',array("label"=>"Documento de Especialidad","type"=>"file"));	?>
		<?php	echo $this->Form->input('tipo_culminacion',array("type"=>"select","label"=>"Tipo Culminación","options"=>array("TITULADO"=>"TITULADO","EGRESADO"=>"EGRESADO")));	?>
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
					<td>&nbsp;</td>
				</tr>
				<tbody>
				<?php $rr = 0;for($ttt = 0; $ttt < 10 ; $ttt++){ ?>
				<tr <?php if(!isset($this->data["Titulo"][$ttt]["id"])) echo 'style="display:none"' ?> id="rt_<?php echo $ttt ?>">
					<?php if(isset($this->data["Titulo"][$ttt]["id"])) { $rr++;echo $this->Form->input('Titulo.'.$ttt.'.id',array("type"=>"hidden")); } ?>
					<td><?php echo $this->Form->input('Titulo.'.$ttt.'.grado',array("label"=>false,"type"=>"select","options"=>array_cpval2key(array("BACHILLER","TITULO","MAESTRIA","DOCTORADO","ESPECIALIDAD","OTROS"))));	?></td>
					<td><?php echo $this->Form->input('Titulo.'.$ttt.'.descripcion',array("label"=>false));	?></td>
					<td><?php echo $this->Form->input('Titulo.'.$ttt.'.instituto_educativo',array("label"=>false,"style"=>"width:120px"));	?></td>
					<td><?php echo $this->Form->input('Titulo.'.$ttt.'.colegiatura',array("label"=>false,"style"=>"width:70px"));	?></td>
					<td><?php echo $this->Form->input('Titulo.'.$ttt.'.fecha',array("label"=>false,"type"=>"date","dateFormat"=>"Y","minYear"=>(date("Y")-60),"maxYear"=>date("Y")));	?></td>
					<td>			
						<?php if(!empty($this->data["Titulo"][$ttt]['archivo'])): ?>	
						<!--span class="lbutton"><a target="_blank" href="<?php echo $this->Html->filepath($this->data["Titulo"][$ttt],"uploads","archivo") ?>">Archivo</a></span-->
						<?php echo $this->Form->input('Titulo.'.$ttt.'.file',array("label"=>false,"type"=>"file"));	?>						
						<?php else: ?>
						<?php echo $this->Form->input('Titulo.'.$ttt.'.file',array("label"=>false,"type"=>"file"));	?>
						<?php endif; ?>
					</td>
				</tr>
				<?php } ?>
				</tbody>
			</table>
		</fieldset>

		<fieldset><legend>Seguro Social</legend>
		<?php	echo $this->Form->input('carnet_seguro',array("label"=>"Seguro Social","style"=>"width:200px"));	?>
		<?php	//echo $this->Form->input('aseguradora',array("label"=>"Aseguradora","style"=>"width:200px"));	?>
		<?php	echo $this->Form->input('fecha_ipss',array("label"=>"Fecha de Inscripción Seguro Social","minYear"=>"1950","dateFormat"=>"DMY","maxYear"=>date("Y")));	?>
		<?php	//echo $this->Form->input('nro_hijos',array("label"=>"Nro de Hijos","style"=>"width:50px"));	?>
		</fieldset>

<div class="submit">
	<input type="submit" value="Grabar" onClick="return confirmAddR()"  /> 
	<span class="lbutton"><?php echo $this->Html->link(__('Regresar', true), array('action' => 'index')); ?></span>
</div>
	</div>
	<div style="clear:both;"></div>





</fieldset>

</div>
</form>

<div id="tabs-3">

<fieldset><legend>Derechohabientes</legend>

	<div class="topnombre">
		NOMBRE: <?php echo $this->data["Registro"]["apellido_paterno"]." ".$this->data["Registro"]["apellido_materno"].", ".$this->data["Registro"]["nombres"]  ?>
		<br>DNI: <?php echo $this->data["Registro"]["dni"] ?>
	</div>

<div style="height:15px;padding-top:10px">
<!--span class="lbutton"><a href="<?php echo Router::url(array("action"=>"add_deps","?"=>array("registro_id"=>$this->params["pass"][0]))); ?>">Agregar Multiples Dependientes</a></span-->
<span class="lbutton"><a href="<?php echo Router::url(array("action"=>"dep_add","?"=>array("registro_id"=>$this->params["pass"][0]))); ?>">Agregar Derechohabiente</a></span>
</div>

<!--div class="submit"><input type="submit" value="Guardar" /></div-->

<style>
.main_container div .dereha tr td{padding-top:8px;padding-bottom:8px}
</style>

	<table class="dereha" cellpadding="5" cellspacing="0">
	<tr>
			<th>Apellidos</th>
			<th>Nombres</th>
			<th>DNI</th>
			<th>Sexo</th>
			<th>Estado Civil</th>
			<th>Fecha Nac.</th>
			<th>Parentesco</th>
			<th>Discapacidad</th>
			<th>Seguro Social</th>
			<th>Acciones</th>
	</tr>
	<?php
	//var_dump($capacitaciones);

	$i = 0;
	foreach ($dependientes as $dependiente):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>

		<td><?php echo $dependiente['Dependiente']['ap_paterno']; ?><?php echo $dependiente['Dependiente']['ap_materno']; ?>&nbsp;</td>
		<td>&nbsp;<?php echo $dependiente['Dependiente']['nombres']; ?></td>
		<td><?php echo $dependiente['Dependiente']['dni']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Dependiente']['sexo']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Dependiente']['estado_civil']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Dependiente']['fecha_nac']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Dependiente']['relacion']; ?>&nbsp;</td>
		<td><?php echo ($dependiente['Dependiente']['discapacidad']==1)?"Si":"No"; ?><?php if(!empty($dependiente['Dependiente']['discapacidad_archivo'])): ?>	
			<span class="lbutton"><a target="_blank" href="<?php echo $this->Html->filepath($dependiente['Dependiente'],"uploads","discapacidad_archivo") ?>">Archivo</a></span>
			<?php endif; ?>
		</td>
		<td><?php echo $dependiente['Dependiente']['social']; ?>&nbsp;</td>
		<td>
			<span class="lbutton"><?php echo $this->Html->link(__('Editar', true), array('controller'=>"registros",'action' => 'dep_edit', $dependiente['Dependiente']['id'],"?"=>array("registro_id"=>$this->params['pass'][0]))); ?>
			</span>
			<span class="lbutton"><?php echo $this->Html->link(__('Eliminar', true), array('controller'=>"registros",'action' => 'dep_delete', $dependiente['Dependiente']['id'],"?"=>array("registro_id"=>$this->params['pass'][0])), null, sprintf(__('Esta seguro de querer eliminar ?', true), $dependiente['Dependiente']['id'])); ?>
			</span>
		</td>
	</tr>
<?php endforeach; ?>
	</table>

</fieldset>

</div>



<div id="tabs-4">

<fieldset><legend>Desempeño</legend>

	<div class="topnombre">
		NOMBRE: <?php echo $this->data["Registro"]["apellido_paterno"]." ".$this->data["Registro"]["apellido_materno"].", ".$this->data["Registro"]["nombres"]  ?>
		<br>DNI: <?php echo $this->data["Registro"]["dni"] ?>
	</div>

<div style="height:15px;padding-top:10px">
<!--span class="lbutton"><a href="<?php echo Router::url(array("action"=>"add_deps","?"=>array("registro_id"=>$this->params["pass"][0]))); ?>">Agregar Multiples Dependientes</a></span-->
<span class="lbutton"><a href="<?php echo Router::url(array("action"=>"desp_add","?"=>array("registro_id"=>$this->params["pass"][0]))); ?>">Agregar Desempeño</a></span>
</div>

<table class="dereha" cellpadding="5" cellspacing="0">
	<tr>
			<th>Ev. Laboral</th>
			<th>Ev. Asistencia</th>
			<th>Ev. Capacitacion</th>
			<th>Ev. Puntualidad</th>
			<th>Periodo</th>
			<th>Acciones</th>
	</tr>
	<?php
	//var_dump($capacitaciones);

	$i = 0;
	foreach ($desempenos as $dependiente):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>

		<td><?php echo $dependiente['Desempeno']['ev_laboral']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Desempeno']['ev_asistencia']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Desempeno']['ev_capacitacion']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Desempeno']['ev_puntualidad']; ?>&nbsp;</td>
		<td><?php echo substr($dependiente['Desempeno']['periodo'],0,4) . "-" .substr($dependiente['Desempeno']['periodo'],4) ; ?>&nbsp;</td>

		<td>
			<span class="lbutton"><?php echo $this->Html->link(__('Editar', true), array('controller'=>"registros",'action' => 'desp_edit', $dependiente['Desempeno']['id'],"?"=>array("registro_id"=>$this->params['pass'][0]))); ?>
			</span>
			<!--span class="lbutton"><?php //echo $this->Html->link(__('Eliminar', true), array('controller'=>"registros",'action' => 'dep_delete', $dependiente['Dependiente']['id'],"?"=>array("registro_id"=>$this->params['pass'][0])), null, sprintf(__('Esta seguro de querer eliminar ?', true), $dependiente['Dependiente']['id'])); ?>
			</span-->
		</td>
	</tr>
<?php endforeach; ?>
	</table>


</fieldset>

</div>


<div id="tabs-5">
	
	<fieldset>

	<div class="topnombre">
		NOMBRE: <?php echo $this->data["Registro"]["apellido_paterno"]." ".$this->data["Registro"]["apellido_materno"].", ".$this->data["Registro"]["nombres"]  ?>
		<br>DNI: <?php echo $this->data["Registro"]["dni"] ?>
	</div>

<div style="height:400px;overflow:scroll;overflow-x:hidden">
	<div id="ajax_cap">
	</div></div>
	</fieldset>

</div>
<div id="tabs-6">
	<fieldset>

	<div class="topnombre">
		NOMBRE: <?php echo $this->data["Registro"]["apellido_paterno"]." ".$this->data["Registro"]["apellido_materno"].", ".$this->data["Registro"]["nombres"]  ?>
		<br>DNI: <?php echo $this->data["Registro"]["dni"] ?>
	</div>

	<div style="height:400px;overflow:scroll;overflow-x:hidden">
	<div id="ajax_doc">
	</div>
</div>
	</fieldset>

</div>
</div>

<?php //echo $this->Form->end(__('Grabar', true));?>
</div>

  <script>
  //$(function() {
    $( "#tabs" ).tabs();
 // });
  </script>

<script LANGUAGE="JavaScript">
function confirmAddR() 
{
		t = $("#RegistroCeseFecha").val();
		c = $("#RegistroCondicionId").val();
		tp = $("#RegistroTipoPersonalId").val();

		if(tp == 4 ){
				if(tp != "00/00/0000" && tp != ""){
					var agree=confirm("Ha seleccionado Reingreso, pero la fecha de Cese Laboral sigue activa, desea continuar de todos modos?");
					if (agree)
						return true;
					else
						return false;
								
				}
		}

		if(t == "00/00/0000" ){
				if(tp != 1){
					var agree=confirm("No ha definido una fecha de Cese Laboral, desea continuar de todos modos?");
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
<script>
$("#ajax_cap").load("<?php echo Router::url(array("controller"=>"capacitacions")); ?>?registro_id=" + <?php echo $this->data["Registro"]["id"] ?>);
$("#ajax_doc").load("<?php echo Router::url(array("controller"=>"documentos")); ?>?registro_id=" + <?php echo $this->data["Registro"]["id"] ?>);
</script>

<style>
.titulosgrid tr,
.titulosgrid td,
.titulosgrid td input{
margin:0;padding:0
}
.input{margin:0}
.main_container table tr td{padding:0}
</style>

<script>
	$('#RegistroCeseFecha').datepicker({
		    showOn: "button",
    		buttonImage: "<?php echo Router::url("/img/calendar.gif") ?>",
     		buttonImageOnly: true,
		    changeMonth: true,
		    changeYear: true,
			yearRange: "<?php echo (date("Y") - 50) ?>:<?php echo date("Y") ?>"
	 });
	//$("#RegistroCeseFecha").mask("99/99/9999");
	$("#RegistroDni").mask("99999999");
	$.mask.definitions['A'] = "[A-Fa-f]";
	//$("#RegistroCarnetSeguro").mask("99999999");
/*
	$('#RegistroCarnetSeguro,#RegistroNombres,#RegistroApellidoPaterno,#RegistroApellidoMaterno').keyup(function(){
		this.value = this.value.toUpperCase();
	});*/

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

var rr = <?php echo $rr ?>;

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
	
	$("#RegistroAreaId").load('<?php echo Router::url("/registros/combo_oficinas"); ?>?id=' + current_org);
	
	return false;
}

</script>


