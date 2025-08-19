<h2><?php  __('Registro');$kk= 1; ?></h2>

<div  id="tabs" class="registros view ctabs">
 <ul>
    <li><a href="#tabs-<?php echo $kk++ ?>">Datos Personales</a></li>
    <li><a href="#tabs-<?php echo $kk++ ?>">Datos Laborales</a></li>
  </ul>

<div id="tabs-1">
	<dl><?php $i = 0; $class = ' class="altrow"';?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nro Ficha'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Historial']['nro_ficha']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nombres'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Historial']['nombres']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Apellido Paterno'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Historial']['apellido_paterno']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Apellido Materno'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Historial']['apellido_materno']; ?>
			&nbsp;
		</dd>

		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha Nacimiento'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Historial']['fecha_nacimiento']; ?>
			&nbsp;
		</dd>
		<!--dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Fecha Fallecimiento'); ?></dt>
		<dd<?php //if ($i++ % 2 == 0) echo $class;?>>
			<?php //echo $registro['Registro']['fecha_fallecimiento']; ?>
			&nbsp;
		</dd-->
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('DNI'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Historial']['dni']; ?>
			&nbsp;
		</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Grupo Sanguineo'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Historial']['sangre']; ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Grado Academico'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Historial']['grado']; ?>
					&nbsp;
				</dd>
		<!--dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Ruc'); ?></dt>
		<dd<?php// if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Registro']['ruc']; ?>
			&nbsp;
		</dd-->
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Sexo'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo ($registro['Historial']['sexo']==1?"Masculino":"Femenino"); ?>
			&nbsp;
		</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Departamento'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Historial']['UbiData']["dpto"]["nombre"]; ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Provincia'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Historial']['UbiData']["dist"]["nombre"]; ?>
					&nbsp;
				</dd>
				<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Distrito'); ?></dt>
				<dd<?php if ($i++ % 2 == 0) echo $class;?>>
					<?php echo $registro['Historial']['UbiData']["prov"]["nombre"]; ?>
					&nbsp;
				</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Domicilio'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Historial']['domicilio']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Telefono'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Historial']['telefono']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Celular'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Historial']['celular']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Email'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Historial']['email']; ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Estado Civil'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['EstadoCivil']['nombre'];//$this->Html->link($registro['EstadoCivil']['nombre'], array('controller' => 'estado_civils', 'action' => 'view', $registro['EstadoCivil']['id'])); ?>
			&nbsp;
		</dd>
		

	<?php	foreach($campos as $campo){
				if($campo["Campo"]["estado"]==1){
	?>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php echo $campo["Campo"]["campo_alias"]; ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Historial'][$campo["Campo"]["original"]]; ?>
			&nbsp;
	</dd>
	<?php	}	} ?>
</dl>
</div>
<div id="tabs-2">
<dl>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Area'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Area']['nombre'];//$this->Html->link($registro['TipoPersonal']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['TipoPersonal']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Tipo Personal'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['TipoPersonal']['nombre'];//$this->Html->link($registro['TipoPersonal']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['TipoPersonal']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Grupo Ocupacional'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['GrupoOcupacional']['nombre'];//$this->Html->link($registro['GrupoOcupacional']['nombre'], array('controller' => 'grupo_ocupacionals', 'action' => 'view', $registro['GrupoOcupacional']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Nivel Ocupacional'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['NivelOcupacional']['nombre'];//$this->Html->link($registro['NivelOcupacional']['nombre'], array('controller' => 'nivel_ocupacionals', 'action' => 'view', $registro['NivelOcupacional']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Organo'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Organo']['nombre'];//$this->Html->link($registro['Organo']['nombre'], array('controller' => 'organos', 'action' => 'view', $registro['Organo']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Cargo'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Cargo']['nombre'];//$this->Html->link($registro['Cargo']['nombre'], array('controller' => 'cargos', 'action' => 'view', $registro['Cargo']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Profesi&oacute;n'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo  $registro['Profesion']['nombre'];//$registro['Condicion']['nombre'];$this->Html->link($registro['Profesion']['nombre'], array('controller' => 'profesions', 'action' => 'view', $registro['Profesion']['id'])); ?>
			&nbsp;
		</dd>
		<dt<?php if ($i % 2 == 0) echo $class;?>><?php __('Condici&oacute;n'); ?></dt>
		<dd<?php if ($i++ % 2 == 0) echo $class;?>>
			<?php echo $registro['Condicion']['nombre']."(".$registro['Historial']['condicion_fecha'].")";//$this->Html->link($registro['Condicion']['nombre'], array('controller' => 'condicions', 'action' => 'view', $registro['Condicion']['id'])); ?>
			&nbsp;
		</dd>
	</dl>
</div>
</div>
  <script>
  //$(function() {
    $( "#tabs" ).tabs();
 // });
  </script>
