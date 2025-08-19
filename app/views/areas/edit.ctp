<div class="cargos form">
<?php echo $this->Form->create('Area');?>
	<fieldset>
		<legend><?php __('Editar Area'); ?></legend>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('nombre');
		echo $this->Form->input('organo_id');
		//echo $this->Form->input('parent_id');
	?>
	</fieldset>
<div class="submit">
	<input type="submit" value="Grabar" /> 
	<span class="lbutton"><?php echo $this->Html->link(__('Regresar', true), array('action' => 'index')); ?></span>
</div>

</form>
</div>

