<div class="tipoDocumentos form">
<?php echo $this->Form->create('TipoDocumento');?>
	<fieldset>
		<legend><?php __('Agregar Tipo Documento'); ?></legend>
	<?php
		echo $this->Form->input('cat_documento_id',array("label"=>"Legajo"));
		echo $this->Form->input('nombre');

		echo $this->Form->input('obligatorio',array("options"=>array(0=>"No",1 => "Si")));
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

		<li><?php echo $this->Html->link(__('Listado Tipo Documentos', true), array('action' => 'index'));?></li>
	</ul>
</div>
