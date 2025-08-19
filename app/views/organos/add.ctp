<div style="height:15px;padding-top:10px">
<span class="lbutton"><a href="#" onclick="javascript:history.back(1);return false;">Regresar</a></span>
</div>

<div class="organos form">
<?php echo $this->Form->create('Organo');?>
	<fieldset>
		<legend><?php __('Agregar Entidad'); ?></legend>
	<?php
		echo $this->Form->input('nombre');
		echo $this->Form->input('parent_id',array("options"=>$orglist));

		echo $this->Form->input('tipo',array("options"=>array(2=>"RED", 3 => "DISTRITO",4 =>"MICRORED",5 => "PS/CS/OTROS")));
		echo $this->Form->input('estado',array("label"=>"Estado","type"=>"select","options"=>array(1 => "Activo",0 => "Inactivo")));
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

		<li><?php echo $this->Html->link(__('Listado Organos', true), array('action' => 'index'));?></li>
	</ul>
</div>
