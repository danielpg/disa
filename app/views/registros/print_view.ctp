<h2><?php  __('Registro');$kk= 1; ?>  
<span class="lbutton" style="font-size:12px"><a  href="#"  onclick="window.print()">Imprimir</a></span>

<!--input type="button" onclick="window.print()" style="display:inline;" value="Imprimir" /--></h2>


	<?php 
		$div_tabs = "";
		foreach($cat_docs as $catdoc){
		//echo "<li><a href='#tabs-".$kk++."'>".$catdoc["CatDocumento"]["nombre"]."<a></li>";

		//$div_tabs .= "<div id='tabs-".($kk - 1) ."'>";

		$div_tabs .= '
<fieldset><legend>'.$catdoc["CatDocumento"]["nombre"].'</legend>
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th>Tipo</th>
			<th>Fecha</th>
			<th>Titulo</th>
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
		<td>'.$item['Documento']['nombre'].'&nbsp;</td>

		<td class="actions">';
			if(!empty($item['Documento']['archivo'])):
			$div_tabs .='<a target="_blank" href="'.$this->Html->filepath($item['Documento'],"uploads","archivo").'">Archivo</a>';
			 endif; 
	$div_tabs .='	</td>
	</tr>';
	 endforeach;endif; 
$div_tabs .="	</table></fieldset>";


		//$div_tabs .="</div>";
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
				<!--dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha Fallecimiento'); ?></dt>
				<dd<?php //if ($i++ % 2 == 0) echo $class;?>>
					<?php //echo $registro['Registro']['fecha_fallecimiento']; ?>
					&nbsp;
				</dd-->

	
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Sexo'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo ($registro['Registro']['sexo']==1?"Masculino":"Femenino"); ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Estado Civil'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo  $registro['EstadoCivil']['nombre'];//$this->Html->link($registro['EstadoCivil']['nombre'], array('controller' => 'estado_civils', 'action' => 'view', $registro['EstadoCivil']['id'])); ?>
					&nbsp;
				</dd>
			<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Grupo Sanguineo'); ?></dt>
				<dd<?php //if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Registro']['sangre']; ?> - <?php echo $registro['Registro']['factor_rh']; ?>
					&nbsp;
				</dd>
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
		<div style="float:left;heigth:200px">
			<img width="200" height="250" src="<?php echo $html->data2img($registro['Registro'],"uploads","foto"); ?>" />
		</div>
		<div style="clear:both"></div>
	</div>

</div>
<div id="tabs-2">
<dl>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Entidad'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Organo']['nombre'];//$this->Html->link($registro['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['Organo']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Oficina'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Area']['nombre'];//$this->Html->link($registro['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['Organo']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Condici&oacute;n Laboral'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Condicion']['nombre'];//$this->Html->link($registro['Condicion']['nombre'], array('controller' => 'condicions', 'action' => 'view', $registro['Condicion']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Grupo Ocupacional'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['GrupoOcupacional']['nombre'];//$this->Html->link($registro['Condicion']['nombre'], array('controller' => 'condicions', 'action' => 'view', $registro['Condicion']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nivel Ocupacional'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['NivelOcupacional']['nombre'];//$this->Html->link($registro['NivelOcupacional']['nombre'], array('controller' => 'nivel_ocupacionals', 'action' => 'view', $registro['NivelOcupacional']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Cargo'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Cargo']['nombre'];//$this->Html->link($registro['Cargo']['nombre'], array('controller' => 'cargos', 'action' => 'view', $registro['Cargo']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Regimen Pensionario'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Regimen']['nombre'];//$registro['Condicion']['nombre'];$this->Html->link($registro['Profesion']['nombre'], array('controller' => 'profesions', 'action' => 'view', $registro['Profesion']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Estado Laboral'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['TipoPersonal']['nombre'];//$this->Html->link($registro['TipoPersonal']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['TipoPersonal']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha de Ingreso'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Registro']['ingreso_lab_fecha'];//$this->Html->link($registro['TipoPersonal']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['TipoPersonal']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha de Nombramiento'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Registro']['condicion_fecha'];//$this->Html->link($registro['TipoPersonal']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['TipoPersonal']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nro de Resolución '); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Registro']['resolucion_nro'];//$this->Html->link($registro['TipoPersonal']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['TipoPersonal']['id'])); ?>
			&nbsp;
		</dd>

		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Sistema Pensionario'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Pension']['nombre'];//$registro['Condicion']['nombre'];$this->Html->link($registro['Profesion']['nombre'], array('controller' => 'profesions', 'action' => 'view', $registro['Profesion']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha de Cese'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Registro']['cese_fecha'];//$registro['Condicion']['nombre'];$this->Html->link($registro['Profesion']['nombre'], array('controller' => 'profesions', 'action' => 'view', $registro['Profesion']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Tiempo de Servicio'); ?> &nbsp;&nbsp;&nbsp;</dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			&nbsp;<?php echo $html->servicio($registro['Registro']['ingreso_lab_fecha'],$registro['Registro']['cese_fecha']); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nivel Educativo'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Registro']['formacion'];//$registro['Condicion']['nombre'];$this->Html->link($registro['Profesion']['nombre'], array('controller' => 'profesions', 'action' => 'view', $registro['Profesion']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Carrera Profesional'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Profesion']['nombre'];//$registro['Condicion']['nombre'];$this->Html->link($registro['Profesion']['nombre'], array('controller' => 'profesions', 'action' => 'view', $registro['Profesion']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Institución Educativa'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Registro']['instituto_educativo'];//$registro['Condicion']['nombre'];$this->Html->link($registro['Profesion']['nombre'], array('controller' => 'profesions', 'action' => 'view', $registro['Profesion']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha de Titulación'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Registro']['fecha_titulo'];//$registro['Condicion']['nombre'];$this->Html->link($registro['Profesion']['nombre'], array('controller' => 'profesions', 'action' => 'view', $registro['Profesion']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Especialidad Medica'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['EspecialidadMedica']['nombre'];//$registro['Condicion']['nombre'];$this->Html->link($registro['Profesion']['nombre'], array('controller' => 'profesions', 'action' => 'view', $registro['Profesion']['id'])); ?>
			<?php if(!empty($registro['Registro']['especialidad_archivo'])): ?>	
			<span class="lbutton"><a target="_blank" href="<?php echo $this->Html->filepath($registro['Registro'],"uploads","especialidad_archivo") ?>">Archivo</a></span>
			<?php endif; ?>
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Tipo de Culminación'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Registro']['tipo_culminacion'];//$registro['Condicion']['nombre'];$this->Html->link($registro['Profesion']['nombre'], array('controller' => 'profesions', 'action' => 'view', $registro['Profesion']['id'])); ?>
			&nbsp;
		</dd>

		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Seguro Social'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Registro']['carnet_seguro'];//$registro['Condicion']['nombre'];$this->Html->link($registro['Profesion']['nombre'], array('controller' => 'profesions', 'action' => 'view', $registro['Profesion']['id'])); ?>
			&nbsp;
		</dd>

		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha de Inscripción'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Registro']['fecha_ipss'];//$registro['Condicion']['nombre'];$this->Html->link($registro['Profesion']['nombre'], array('controller' => 'profesions', 'action' => 'view', $registro['Profesion']['id'])); ?>
			&nbsp;
		</dd>

		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nro de Hijos'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Registro']['nro_hijos'];//$registro['Condicion']['nombre'];$this->Html->link($registro['Profesion']['nombre'], array('controller' => 'profesions', 'action' => 'view', $registro['Profesion']['id'])); ?>
			&nbsp;
		</dd>
	</dl>
</div>

		<fieldset style="width:"><legend>Otros Titulos / Grados</legend>

<?php if(!empty($titulos)): ?>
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
<?php endif; ?>


		</fieldset>

<fieldset><legend>Derechohabientes</legend>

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
	</tr>
	<?php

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
	</tr>
<?php endforeach; ?>
	</table>

</fieldset>




<fieldset><legend>Desempeño</legend>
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
</fieldset>


<fieldset><legend>Capacitaciones</legend>
<div id="tabs-3"> 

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
</fieldset>

<?php echo $div_tabs ?>


</div> 

<fieldset><legend>Desplazamiento de Personal</legend>
<table cellpadding="0" cellspacing="0">
	<tr>
			<th>Legajo<?php // echo $this->Paginator->sort('registro_id');?></th>
			<th>De la Entidad<?php // echo $this->Paginator->sort('organo_id');?></th>
			<th>Hacia Entidad<?php // echo $this->Paginator->sort('organo_id');?></th>

			<th>Estado Laboral</th>
			<th>Tipo de Movimiento</th>
			<th>Tipo de Desplazamiento</th>
			<th>Nro Documento</th>
			<th>Fecha Doc</th>
			<th>Fecha Recepción</th>
			<th class="actions">&nbsp;</th>
	</tr>
	<?php
	$i = 0;
	foreach ($movimientos as $movimiento):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td><?php echo $movimiento['Registro']['apellido_paterno']." ".$movimiento['Registro']['apellido_materno'].", ".$movimiento['Registro']['nombres']; 
			//$this->Html->link($movimiento['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $movimiento['Organo']['id'])); 
			?>&nbsp;</td>
		<td>
			<?php echo $movimiento['OrganoInicial']['nombre'];//echo $this->Html->link($movimiento['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $movimiento['Organo']['id'])); ?>
		</td>
		<td>
			<?php echo (empty($movimiento['Movimiento']['hacia_entidad']) ? $movimiento['Organo']['nombre']: $movimiento['Movimiento']['hacia_entidad']); ?>
		</td>
		<td>
			<?php echo $movimiento['TipoPersonal']['nombre'];//echo $this->Html->link($movimiento['Condicion']['nombre'], array('controller' => 'condicions', 'action' => 'view', $movimiento['Condicion']['id'])); ?>
		</td>
		<td>
			<?php echo $movimiento['TipoMovimiento']['nombre']; ?>
		</td>
		<td>
			<?php echo $tipo_desplazamientos[$movimiento['Movimiento']['tipo_desplazamiento_id']]; ?>
		</td>
		<td><?php echo $movimiento['Movimiento']['nro_documento']; ?>&nbsp;</td>
		<td><?php echo $movimiento['Movimiento']['fecha_doc']; ?>&nbsp;</td>
		<td><?php echo $movimiento['Movimiento']['fecha_oficina']; ?>&nbsp;</td>

		<td class="actions">
			<?php if(!empty($movimiento['Movimiento']['archivo'])): ?>	
			<div style="height:24px"><a target="_blank" href="<?php echo $this->Html->filepath($movimiento['Movimiento'],"uploads","archivo") ?>">Archivo</a></div>
			<?php endif; ?>
		</td>
	</tr>
<?php endforeach; ?>
	</table>
</fieldset>

<script>
function printMe() {
  window.print();
}

</script>

