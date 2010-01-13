<span class="nav"><?php echo anchor('tyzen/cities', $this->lang->line('ty_back'));?></span>
<div class="validation-error"><?php echo $this->validation->error_string; ?></div>
<?=form_open('tyzen/cities/edit/'.$city['cities_id']);?>
	<table>
		<?php foreach(array_keys($this->config->item('ty_db_fields_cities')) as $field) { ?>
		<tr>
			<td><label for="<?=$field?>"><?=$this->lang->line('ty_'.$field)?></label></td>
			<td><?php echo $city[$field];?></td>
			<td><input id="<?=$field?>" name="<?=$field?>" type="text" value="<?php echo $this->validation->$field;?>" /></td>
		</tr>
		<?php } ?>
		<tr>
			<td><label for="name"><?=$this->lang->line('ty_name')?></label></td>
			<td><?php echo $city['name'];?></td>
			<td><input id="name" name="name" type="text" value="<?php echo $this->validation->name;?>" /></td>
		</tr>
		<tr>
			<td><label for="country_id"><?=$this->lang->line('ty_country_id')?></label></td>
			<td><?php echo $city['country_id'];?></td>
			<td><input id="country_id" name="country_id" type="text" value="<?php echo $this->validation->country_id;?>" /></td>
		</tr>
	</table>
	<input name="submit" value="OK" type="submit" accesskey="s" />
</form>
