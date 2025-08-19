<div class="documentos form">
<?php $this->Form->create('Dependiente',array("type"=>"file"));?>
<form enctype="multipart/form-data" method="post" xaccept-charset="utf-8">
	<fieldset style="width:500px">
		<legend><?php __('Agregar Dependiente'); ?></legend>

			<?php echo $this->Form->input('registro_id',array("type"=>"hidden","value"=>$this->params["url"]["registro_id"])); ?> 
<?php
		$item = ClassRegistry::getObject("controller")->Registro->findBasic($this->params["url"]["registro_id"]);
		echo "<div class='topnombre'>NOMBRE: ".$item["Registro"]["apellido_paterno"]." ".$item["Registro"]["apellido_materno"].", ".$item["Registro"]["nombres"];
		echo "<br>DNI: ".$item["Registro"]["dni"]."</div>";
?>

			<?php echo $this->Form->input('ap_paterno',array("label"=>"Apellido Paterno")); ?> 
			<?php echo $this->Form->input('ap_materno',array("label"=>"Apellido Materno")); ?> 
			<?php echo $this->Form->input('nombres'); ?> 
			<?php echo $this->Form->input('dni',array("label"=>"DNI","style"=>"width:70px")); ?> 
			<?php echo $this->Form->input('social',array("label"=>"Código Seguro Social","style"=>"width:70px")); ?>
			<?php echo $this->Form->input('sexo',array("type"=>"select","options"=>array("MASCULINO"=>"M","FEMENINO"=>"F"))); ?> 
			<?php echo $this->Form->input('estado_civil',array("type"=>"select","options"=>array("SOLTERO"=>"Soltero","CASADO"=>"Casado","VIUDO"=>"Viudo","DIVORCIADO"=>"Divorciado"))); ?> 
			<?php echo $this->Form->input('fecha_nac',array("maxYear"=>date("Y"),"minYear"=>date("Y") - 80)); ?>
			<?php echo $this->Form->input('relacion',array("type"=>"select","label"=>"Parentesco","options"=>array("0"=>"-Seleccione-","ESPOSO(A)"=>"ESPOSO(A)","HIJO(A)"=>"HIJO(A)"))); ?> 


		<fieldset><legend>Discapacidad</legend>
		
			<table><tr><td align="left"">
			<?php echo $this->Form->input('discapacidad',array("type"=>"select","label"=>"Discapacidad","options"=>array("0"=>"No",1 =>"Si"))); ?> 
				</td><td align="left">
			<?php echo $this->Form->input('file',array("type"=>"file","label"=>"Archivo")); ?>
			</td></tr></table>
	
		</fieldset>


	</fieldset>
<div class="submit">
	<input type="submit" value="Grabar" /> 
	<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>
</div>

</div>
<script>

	$("#DependienteDni").mask("99999999");
</script>


