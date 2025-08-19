<div class="documentos form">
<?php $this->Form->create('Desempeno',array("type"=>"file"));?>
<form enctype="multipart/form-data" method="post" xaccept-charset="utf-8">
	<fieldset style="width:500px">
		<legend>Agregar Desempeño</legend>

			<?php echo $this->Form->input('registro_id',array("type"=>"hidden","value"=>$this->params["url"]["registro_id"])); ?> 
<?php
		$item = ClassRegistry::getObject("controller")->Registro->findBasic($this->params["url"]["registro_id"]);
		echo "<div class='topnombre'>NOMBRE: ".$item["Registro"]["apellido_paterno"]." ".$item["Registro"]["apellido_materno"].", ".$item["Registro"]["nombres"];
		echo "<br>DNI: ".$item["Registro"]["dni"]."</div>";
?>

			<?php echo $this->Form->input('ev_laboral',array("label"=>"Evaluación Desempeño Laboral")); ?> 
			<?php echo $this->Form->input('ev_asistencia',array("label"=>"Evaluación Asistencia")); ?> 
			<?php echo $this->Form->input('ev_capacitacion',array("label"=>"Evaluación Capacitación")); ?> 
			<?php echo $this->Form->input('ev_puntualidad',array("label"=>"Evaluación Puntualidad")); ?> 

			<?php echo $this->Form->input('periodo',array("type"=>"select","label"=>"Periodo de Evaluación","options"=>
				array(
				201201 => "2012- I",
				201202 => "2012- II",
				201301 => "2013- I",
				201302 => "2013- II",
				201401 => "2014- I",
				201402 => "2014- II",
				201501 => "2015- I",
				201502 => "2015- II",
				201601 => "2016- I",
				201602 => "2016- II"
			))); ?> 


	</fieldset>
<div class="submit">
	<input type="submit" value="Grabar" /> 
	<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>
</div>

</div>
<script>

	//$("#DependienteDni").mask("99999999");
</script>


