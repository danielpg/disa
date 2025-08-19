<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>

<div class="logins form">
<?php echo $this->Form->create('Login');?>
	<fieldset style="width:500px">
		<legend><?php __('Editar Login'); ?></legend>
	<?php
		echo $this->Form->input('id');
		//echo $this->Form->input('registro_id',array("type"=>"hidden"));
		echo $this->Form->input('role_id');
		echo $this->Form->input('nombres',array("label"=>"Nombre"));
		echo $this->Form->input('username');
		echo $this->Form->input('password',array("label"=>"Nuevo Password"));
		echo $this->Form->input('confirm_password',array("type"=>"password"));
		echo $this->Form->input('login_status',array("label"=>"Estado","type"=>"select","options"=>array(1 => "Activo",0 => "Inactivo")));
	?>

		<?php	echo $this->Form->input('org1',array("id"=>"org1","type"=>"select","options"=>$direcciones,"label"=>"Dirección"));	?>
		<?php	echo $this->Form->input('org2',array("id"=>"org2",'xempty'=>true,"type"=>"select","options"=>$redes,"label"=>"Red"));	?>

		<div class="input select">
			<label for="RegistroAreaId">Micro Red</label>
			<select name="data[Login][org3]" id="org3">

			</select>
		</div>
		<div class="input select">
			<label for="RegistroAreaId">Establecimiento</label>
			<select name="data[Login][org4]" id="org4">

			</select>
		</div>


	</fieldset>
<?php echo $this->Form->end(__('Grabar', true));?>
</div>
<script type="text/javascript">
    $("#org3").jCombo("<?php echo Router::url("/registros/combo_organos") ?>?id=", { 	
		parent: "#org2" 	
		<?php if(!empty($this->data["Login"]["org3"]))echo ",selected_value:".$this->data["Login"]["org3"]; ?>
		<?php if(!empty($this->data["Login"]["org3"]))echo ",parent_value:".$this->data["Login"]["org2"]; ?>
	});
    $("#org4").jCombo("<?php echo Router::url("/registros/combo_organos") ?>?id=", { 	
		parent: "#org3" 	
		<?php if(!empty($this->data["Login"]["org4"]))echo ",selected_value:".$this->data["Login"]["org4"]; ?>
		<?php if(!empty($this->data["Login"]["org4"]))echo ",parent_value:".$this->data["Login"]["org3"]; ?>	
	});
</script>
