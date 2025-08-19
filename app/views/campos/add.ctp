<div class="campos form">
<?php echo $this->Form->create('Campo');?>
	<fieldset>
		<legend><?php __('Add Campo'); ?></legend>
	<?php
		echo $this->Form->input('original');
		echo $this->Form->input('campo_alias');
		echo $this->Form->input('tabla');
		echo $this->Form->input('estado',array("options"=>array(1=>"Activo",0 => "Inactivo")));
	?>
	</fieldset>
<div class="submit">
	<input type="submit" value="Grabar" /> 
	<span class="lbutton"><?php echo $this->Html->link(__('Regresar', true), array('action' => 'index')); ?></span>
</div>
</form>
</div>
<div class="actions">
	<h3><?php __('Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('List Campos', true), array('action' => 'index'));?></li>
	</ul>
</div>



