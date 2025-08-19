
<div class="registros form">
<form method="post">
<?php $this->Form->create('Dependiente', array('type' => 'file')); ?>
	<fieldset style="padding:0">
	<legend><?php __('Dependientes'); ?></legend>


	<table cellspacing=0 cellpadding=0>
		<?php foreach(range(0,7) as $i): ?>
		<tr>	
			<td>
	<?php echo $this->Form->input('Dependiente.'.$i.'.registro_id',	array("type"=>"hidden","value"=>$this->params["url"]["registro_id"])); ?> 

			<?php echo $this->Form->input('Dependiente.'.$i.'.ap_paterno'); ?> </td>
			<td><?php echo $this->Form->input('Dependiente.'.$i.'.ap_materno'); ?> </td>
			<td><?php echo $this->Form->input('Dependiente.'.$i.'.nombres'); ?> </td>
			<td><?php echo $this->Form->input('Dependiente.'.$i.'.dni',array("label"=>"DNI","style"=>"width:70px")); ?> </td>
			<td><?php echo $this->Form->input('Dependiente.'.$i.'.sexo',array("type"=>"select","options"=>array("MASCULINO"=>"M","FEMENINO"=>"F"))); ?> </td>
			<td><?php echo $this->Form->input('Dependiente.'.$i.'.estado_civil',array("type"=>"select","options"=>array("SOLTERO"=>"Soltero","CASADO"=>"Casado","VIUDO"=>"Viudo","DIVORCIADO"=>"Divorciado"))); ?> </td>
			<td><?php echo $this->Form->input('Dependiente.'.$i.'.fecha_nac',array("maxYear"=>date("Y"),"minYear"=>date("Y") - 80)); ?> </td>
			<td><?php echo $this->Form->input('Dependiente.'.$i.'.relacion',array("type"=>"select","options"=>array("0"=>"-Seleccione-","ESPOSO(A)"=>"ESPOSO(A)","HIJO(A)"=>"HIJO(A)"))); ?> </td>
		</tr>
		<?php endforeach; ?>
	</table>

	</fieldset>
<div class="submit">
	<input type="submit" value="Grabar" /> 
	<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>
</div>



</div>

<script>

	$("#Dependiente0Dni,#Dependiente1Dni,#Dependiente2Dni,#Dependiente3Dni,#Dependiente4Dni,#Dependiente5Dni,#Dependiente6Dni").mask("99999999");
</script>



