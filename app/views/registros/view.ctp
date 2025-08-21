<h2><?php  __('Registro');$kk= 1; ?>  
<span class="lbutton" style="font-size:12px"><a  href="#"  onclick="printIframe(<?php echo $registro['Registro']['id'] ?>,'printframe')">Imprimir</a></span>

<!--input type="button" onclick="window.print()" style="display:inline;" value="Imprimir" /--></h2>
		<?php	echo "<div class='topnombre'>NOMBRE: ".$registro["Registro"]["apellido_paterno"]." ".$registro["Registro"]["apellido_materno"].", ".$registro["Registro"]["nombres"];
			echo "<br>DNI: ".$registro["Registro"]["dni"]."</div>";
		?>

<div  id="tabs" class="registros view ctabs">
 <ul>
    <li><a href="#tabs-<?php echo $kk++ ?>">DATOS PERSONALES</a></li>
    <li><a href="#tabs-<?php echo $kk++ ?>">DATOS LABORALES</a></li>
    <li><a href="#tabs-<?php echo $kk++ ?>">DERECHOHABIENTES</a></li>
    <li><a href="#tabs-<?php echo $kk++ ?>">DESEMPE&ntilde;O</a></li>
    <li><a href="#tabs-<?php echo $kk++ ?>">CAPACITACIONES</a></li>
    <li><a href="#tabs-<?php echo $kk++ ?>">DEZPLAZAMIENTO DE PERSONAL</a></li>
	<?php 
		$div_tabs = "";
		foreach($cat_docs as $catdoc){
			if(empty($catdoc["CatDocumento"]["nombre"]))continue;
		echo "<li><a href='#tabs-".$kk++."'>".$catdoc["CatDocumento"]["nombre"]."<a></li>";

		$div_tabs .= "<div id='tabs-".($kk - 1) ."'>";

		$div_tabs .= '<div style="height:400px;overflow:scroll;overflow-x:hidden">';
		if($catdoc["CatDocumento"]["id"] == 15 ){
			foreach($docs_obligatorios as $did => $tmp){
				$div_tabs .= '<div class="box_warning">El siguiente documento no esta presente: '.$tipo_docs[$did].'</div>';
			}
		}

		$div_tabs .= '	<table cellpadding="0" cellspacing="0">
	<tr>
			<th>Tipo</th>
			<th>Fecha Doc.</th>
			<th>Fecha Oficina</th>
			<th># Documento</th>';
	if($catdoc["CatDocumento"]["id"] == 18  || $catdoc["CatDocumento"]["id"] == 7){
		$div_tabs .= '<th>Fin de Vigencia</th>';
		$div_tabs .= '<th>Numero de Dias</th>';
	}
		$div_tabs .= '	<th>Observaciones</th>
			<th class="actions">Archivo</th>
	</tr>
	';
	$i = 0;
	if(isset($user_docs[$catdoc["CatDocumento"]["id"]] )):
	foreach($user_docs[$catdoc["CatDocumento"]["id"]] as $item):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}

	$div_tabs .= '
	<tr'.$class.'>
		<td>'.$item['TipoDocumento']['nombre'].'&nbsp;</td>
		<td>'.$item['Documento']['fecha'].'&nbsp;</td>
		<td>'.$item['Documento']['fecha_oficina'].'&nbsp;</td>
		<td>'.$item['Documento']['nro_ficha'].'&nbsp;</td>';

	if($catdoc["CatDocumento"]["id"] == 18 || $catdoc["CatDocumento"]["id"] == 7 ){
		$div_tabs .= '<td>'.$item['Documento']['fin_vigencia'].'</td>';
		$div_tabs .= '<td>'.$html->goce($item['Documento']['fecha'],$item['Documento']['fin_vigencia']).'</td>';

	}

	$div_tabs .= '<td>'.$item['Documento']['nombre'].'&nbsp;</td>

		<td class="actions">';
			if(!empty($item['Documento']['archivo'])):
			$div_tabs .='<a target="_blank" href="'.$this->Html->filepath($item['Documento'],"uploads","archivo").'">Archivo</a>';
			 endif; 
	$div_tabs .='	</td>
	</tr>';
	 endforeach;endif; 
$div_tabs .="	</table></div>";


		$div_tabs .="</div>";


	} ?>
  </ul>

<?php

?>


<div id="tabs-1">


	<div>
		<div style="float:left;width:400px">
			<dl><?php $i = 0; $class = ' class="altrow"';?>

				<!--dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Id'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['id']; ?>
					&nbsp;
				</dd-->
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nro CUS'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['nro_ficha']; ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nombres'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['nombres']; ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Apellido Paterno'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['apellido_paterno']; ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Apellido Materno'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['apellido_materno']; ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('DNI'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['dni']; ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha Nacimiento'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['fecha_nacimiento']; ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Lugar Nacimiento'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['lugar_nacimiento']; ?>
					&nbsp;
				</dd>

				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Sexo'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo ($registro['Registro']['sexo']==1?"Masculino":"Femenino"); ?>
					&nbsp;
				</dd>
				<!--dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha Fallecimiento'); ?></dt>
				<dd<?php //if ($i++ % 2 == 0) echo $class;?>>
					<?php //echo $registro['Registro']['fecha_fallecimiento']; ?>
					&nbsp;
				</dd-->
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Estado Civil'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo  $registro['EstadoCivil']['nombre'];//$this->Html->link($registro['EstadoCivil']['nombre'], array('controller' => 'estado_civils', 'action' => 'view', $registro['EstadoCivil']['id'])); ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Grupo Sanguineo'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['sangre']."-".$registro['Registro']['factor_rh'];  ?>
					&nbsp;
				</dd>

				<!--dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Ruc'); ?></dt>
				<dd<?php //if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['ruc']; ?>
					&nbsp;
				</dd-->
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Departamento'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['UbiData']["dpto"]["nombre"]; ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Provincia'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['UbiData']["dist"]["nombre"]; ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Distrito'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['UbiData']["prov"]["nombre"]; ?>
					&nbsp;
				</dd>

				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Dirección'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['domicilio']; ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Telefono'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['telefono']; ?> 

					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Celular'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['celular']; ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Email'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['email']; ?>
					&nbsp;
				</dd>


			<?php foreach($campos as $campo){
						if($campo["Campo"]["estado"]==1){
			?>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php echo $campo["Campo"]["campo_alias"]; ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro'][$campo["Campo"]["original"]]; ?>
					&nbsp;
				</dd>
			<?php	}	} ?>
			</dl>

		</div>
		<?php if(!empty($registro['Registro']["foto"])): ?>
		<div style="float:left;heigth:200px">
			<img width="200" height="250" src="<?php echo $html->data2img($registro['Registro'],"uploads","foto"); ?>" />
		</div>
		<?php endif; ?>
		<div style="clear:both"></div>
	</div>

</div>
<div id="tabs-2">

<div style="width:400px;float:left">
<dl>
				<!--dt<?php //if ($i % 2 == 0) echo $class;?>><?php __('Grado Academico'); ?></dt>
				<dd<?php // if ($i++ % 2 == 0) echo $class;?>>
					<?php //echo $registro['Registro']['grado']; ?>
					&nbsp;
				</dd-->
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Entidad'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  mb_strtoupper($registro['Organo']['nombre'], 'UTF-8');;//$this->Html->link($registro['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['Organo']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Oficina'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  $registro['Area']['nombre'];//$this->Html->link($registro['TipoPersonal']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['TipoPersonal']['id'])); ?>
			&nbsp;
		</dd>

		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Condición Laboral'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo $registro['Condicion']['nombre'];//$this->Html->link($registro['Condicion']['nombre'], array('controller' => 'condicions', 'action' => 'view', $registro['Condicion']['id'])); ?>
			&nbsp;
		</dd>

		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Grupo Ocupacional'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  $registro['GrupoOcupacional']['nombre'];//$this->Html->link($registro['GrupoOcupacional']['nombre'], array('controller' => 'grupo_ocupacionals', 'action' => 'view', $registro['GrupoOcupacional']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nivel Ocupacional'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  $registro['NivelOcupacional']['nombre'];//$this->Html->link($registro['NivelOcupacional']['nombre'], array('controller' => 'nivel_ocupacionals', 'action' => 'view', $registro['NivelOcupacional']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Cargo'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  $registro['Cargo']['nombre'];//$this->Html->link($registro['Cargo']['nombre'], array('controller' => 'cargos', 'action' => 'view', $registro['Cargo']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Regimen Pensionario'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Regimen']['nombre'];//$this->Html->link($registro['TipoPersonal']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['TipoPersonal']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Estado Laboral'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['TipoPersonal']['nombre'];//$this->Html->link($registro['TipoPersonal']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['TipoPersonal']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha de Ingreso'); ?> &nbsp;&nbsp;&nbsp;</dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo $registro['Registro']['ingreso_lab_fecha'];//$this->Html->link($registro['Condicion']['nombre'], array('controller' => 'condicions', 'action' => 'view', $registro['Condicion']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha de Nombramiento'); ?> &nbsp;&nbsp;&nbsp;</dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo $registro['Registro']['condicion_fecha'];//$this->Html->link($registro['Condicion']['nombre'], array('controller' => 'condicions', 'action' => 'view', $registro['Condicion']['id'])); ?>
			&nbsp;
		</dd>

	<?php if(!empty($registro["Registro"]['archivo_nombramiento'])): ?>
		<dt<?php if ($i % 2 == 0) echo $class;?>>Archivo de Resolución&nbsp;&nbsp;&nbsp;</dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<table border=0 cellpadding=0 cellspacing=0><tr><td>
			<span class="lbutton"><a target="_blank" href="<?php echo $this->Html->filepath($registro['Registro'],'uploads','archivo_nombramiento') ?>">Archivo</a></span>
			</td></tr></table>
		</dd>
	<?php endif; ?>



		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nro de Resolución'); ?> &nbsp;&nbsp;&nbsp;</dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo $registro['Registro']['resolucion_nro'];//$this->Html->link($registro['Condicion']['nombre'], array('controller' => 'condicions', 'action' => 'view', $registro['Condicion']['id'])); ?>
			&nbsp;
		</dd>
		<!--dt<?php //if ($i % 2 == 0) echo $class;?>><?php //__('Regimen'); ?> &nbsp;&nbsp;&nbsp;</dt>
		<dd<?php //if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php //echo  mb_strtoupper($registro['Registro']['regimen'], 'UTF-8');//$this->Html->link($registro['Condicion']['nombre'], array('controller' => 'condicions', 'action' => 'view', $registro['Condicion']['id'])); ?>
			&nbsp;
		</dd-->

		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Sistema Pensionario'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  mb_strtoupper($registro['Pension']['nombre']);//$this->Html->link($registro['TipoPersonal']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['TipoPersonal']['id'])); ?>
			&nbsp;
		</dd>


		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha de Cese Laboral'); ?> &nbsp;&nbsp;&nbsp;</dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo $registro['Registro']['cese_fecha'];//$this->Html->link($registro['Condicion']['nombre'], array('controller' => 'condicions', 'action' => 'view', $registro['Condicion']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Tiempo de Servicio'); ?> &nbsp;&nbsp;&nbsp;</dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo $html->servicio($registro['Registro']['ingreso_lab_fecha'],$registro['Registro']['cese_fecha']); ?>
			&nbsp;
		</dd>

	</dl>
</div>
<div style="width:400px;float:left">

<fieldset><legend>Nivel Educativo</legend>
<dl>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nivel Educativo'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  $registro['Registro']['formacion'];//$this->Html->link($registro['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['Organo']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Carrera Profesional'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  $registro['Profesion']['nombre'];//$this->Html->link($registro['TipoPersonal']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['TipoPersonal']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Institución Educativa'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  mb_strtoupper($registro['Registro']['instituto_educativo'], 'UTF-8');;//$this->Html->link($registro['GrupoOcupacional']['nombre'], array('controller' => 'grupo_ocupacionals', 'action' => 'view', $registro['GrupoOcupacional']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha Titulación'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  $registro['Registro']['fecha_titulo'];//$this->Html->link($registro['NivelOcupacional']['nombre'], array('controller' => 'nivel_ocupacionals', 'action' => 'view', $registro['NivelOcupacional']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Especialidad Medica'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  $registro['EspecialidadMedica']['nombre'];//$this->Html->link($registro['NivelOcupacional']['nombre'], array('controller' => 'nivel_ocupacionals', 'action' => 'view', $registro['NivelOcupacional']['id'])); ?>
			<?php if(!empty($registro['Registro']['especialidad_archivo'])): ?>	
			<span class="lbutton"><a target="_blank" href="<?php echo $this->Html->filepath($registro['Registro'],"uploads","especialidad_archivo") ?>">Archivo</a></span>
			<?php endif; ?>
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Tipo de  Culminación'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  $registro['Registro']['tipo_culminacion'];//$this->Html->link($registro['NivelOcupacional']['nombre'], array('controller' => 'nivel_ocupacionals', 'action' => 'view', $registro['NivelOcupacional']['id'])); ?>
			&nbsp;
		</dd>
</dl>
</fieldset>

<fieldset><legend>Seguro Social</legend>
<dl>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Seguro Social'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  $registro['Registro']['carnet_seguro'];//$this->Html->link($registro['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['Organo']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha de Inscripción'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  $registro['Registro']['fecha_ipss'];//$this->Html->link($registro['TipoPersonal']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['TipoPersonal']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nro de Hijos'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo  $registro['Registro']['nro_hijos'];//$this->Html->link($registro['GrupoOcupacional']['nombre'], array('controller' => 'grupo_ocupacionals', 'action' => 'view', $registro['GrupoOcupacional']['id'])); ?>
			&nbsp;
		</dd>
</dl>
</fieldset>

</div>
<div style="clear:both"></div>


<?php if(!empty($titulos)): ?>
<fieldset><legend>Otros Titulos</legend>
<table>
<tr>
	<td>Tipo</td>	
	<td>Descripción</td>	
	<td>Institución Educativa</td>	
	<td>Colegiatura</td>	
	<td>Año</td>	
	<td>&nbsp;</td>	
</tr>
<?php foreach($titulos as $item): ?>
	<tr>
		<td><?php echo $item["Titulo"]["grado"] ?></td>
		<td><?php echo $item["Titulo"]["descripcion"] ?></td>
		<td><?php echo $item["Titulo"]["instituto_educativo"] ?></td>
		<td><?php echo $item["Titulo"]["colegiatura"] ?></td>
		<td><?php echo $item["Titulo"]["fecha"] ?></td>
		<td>		
			<?php if(!empty($item["Titulo"]['archivo'])): ?>	
				<span class="lbutton"><a target="_blank" href="<?php echo $this->Html->filepath($item["Titulo"],"uploads","archivo") ?>">Archivo</a>
				</span>
			<?php endif; ?>
		</td>
	</tr>
<?php endforeach; ?>
</table>
</fieldset>
<?php endif; ?>

</div>

<div id="tabs-3"> 
<div style="height:400px;overflow:scroll;overflow-x:hidden">
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th>Ap. Paterno</th>
			<th>Ap. Materno</th>
			<th>Nombres</th>
			<th>DNI</th>
			<th>Sexo</th>
			<th>Estado Civil</th>
			<th>Fecha Nac.</th>
			<th>Parentesco</th>
			<th>Discapacidad</th>
			<th>Seguro Social</th>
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

		<td><?php echo $dependiente['Dependiente']['ap_paterno']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Dependiente']['ap_materno']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Dependiente']['nombres']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Dependiente']['dni']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Dependiente']['sexo']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Dependiente']['estado_civil']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Dependiente']['fecha_nac']; ?>&nbsp;</td>
		<td><?php echo $dependiente['Dependiente']['relacion']; ?>&nbsp;</td>
		<td><?php echo ($dependiente['Dependiente']['discapacidad']==1)?"Si":"No"; ?> 
			<?php if(!empty($dependiente['Dependiente']['discapacidad_archivo'])): ?>	
			<span class="lbutton"><a target="_blank" href="<?php echo $this->Html->filepath($dependiente['Dependiente'],"uploads","discapacidad_archivo") ?>">Archivo</a></span>
			<?php endif; ?>
		</td>
		<td><?php echo $dependiente['Dependiente']['social']; ?>&nbsp;</td>
	</tr>
<?php endforeach; ?>
	</table>
</div>
</div>

<div id="tabs-4">



<table width="100%" class="dereha" cellpadding="5" cellspacing="0">
	<tr>
			<th>Ev. Laboral</th>
			<th>Ev. Asistencia</th>
			<th>Ev. Capacitacion</th>
			<th>Ev. Puntualidad</th>
			<th>Periodo</th>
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
		<td><?php echo $dependiente['Desempeno']['periodo']; ?>&nbsp;</td>
	</tr>
<?php endforeach; ?>
	</table>


</div>


<div id="tabs-5"> 
<div style="height:400px;overflow:scroll;overflow-x:hidden">
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th>Tipo</th>
			<th>Fecha</th>
			<th>Horas Aca.</th>
			<th>Creditos</th>
			<th>Nombre</th>
			<th class="actions">Archivo</th>
	</tr>
	<?php
	//var_dump($capacitaciones);

	$i = 0;
	foreach ($capacitaciones as $Cpacitacion):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td><?php echo $Cpacitacion['TipoCapacitacion']['nombre']; ?>&nbsp;</td>
		<td><?php echo $Cpacitacion['Capacitacion']['fecha']; ?>&nbsp;</td>
		<td><?php echo $Cpacitacion['Capacitacion']['horas_academicas']; ?>&nbsp;</td>
		<td><?php echo $Cpacitacion['Capacitacion']['creditos']; ?>&nbsp;</td>
		<td><?php echo $Cpacitacion['Capacitacion']['nombre']; ?>&nbsp;</td>
		<td class="actions">
			<?php if(!empty($Cpacitacion['Capacitacion']['archivo'])): ?>	
			<a target="_blank" href="<?php echo $this->Html->filepath($Cpacitacion['Capacitacion'],"uploads","archivo") ?>">Archivo</a>
			<?php endif; ?>
			<?php //echo $this->Html->link(__('Ver', true), array('action' => 'view', $Cpacitacion['Capacitacion']['id'])); ?>
			<?php //echo $this->Html->link(__('Editar', true), array('action' => 'edit', $Capacitacion['Capacitacion']['id'])); ?>
			<?php //echo $this->Html->link(__('Eliminar', true), array('action' => 'delete', $Capacitacion['Capacitacion']['id']), null, sprintf(__('Esta seguro de querer eliminar # %s?', true), $Capacitacion['Capacitacion']['id'])); ?>
		</td>
	</tr>
<?php endforeach; ?>
	</table>
</div>
</div>

<div id="tabs-6"> 
<div style="height:400px;overflow:scroll;overflow-x:hidden">



</div>
</div>

<?php echo $div_tabs ?>


</div> 

<script>
$("#tabs-6 div").load("<?php echo Router::url(array("controller"=>"movimientos")); ?>?ajax=1&registro_id=" + <?php echo $registro["Registro"]["id"] ?>);
</script>

  <script>
  //$(function() {
    $( "#tabs" ).tabs();
 // });
  </script>
