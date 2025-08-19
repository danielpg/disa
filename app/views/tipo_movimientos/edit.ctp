<div class="tipoDocumentos form">
<?php echo $this->Form->create('TipoMovimiento');?>
	<fieldset>
		<legend><?php __('Editar Tipo Movimiento'); ?></legend>
	<?php

		echo $this->Form->input('id');
		echo $this->Form->input('nombre');
	
	?>
	</fieldset>
<div class="submit">
	<input type="submit" value="Grabar" /> 
	<span class="lbutton"><?php echo $this->Html->link(__('Regresar', true), array('action' => 'index')); ?></span>
</div>
</form>
</div>

