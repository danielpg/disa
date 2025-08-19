<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>

<div class="tipoPersonals form">
<?php echo $this->Form->create('Profesion');?>
	<fieldset>
		<legend><?php __('Agregar Profesion'); ?></legend>
	<?php
		echo $this->Form->input('nombre');

	?>
	</fieldset>
<div class="submit">
	<input type="submit" value="Grabar" /> 
	<span class="lbutton"><?php echo $this->Html->link(__('Regresar', true), array('action' => 'index')); ?></span>
</div>
</form>
</div>
<div class="actions">
	<h3><?php __('Acciones'); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('Listado Profesiones', true), array('action' => 'index'));?></li>
	</ul>
</div>
