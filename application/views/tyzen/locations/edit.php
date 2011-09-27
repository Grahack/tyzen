<span class="nav"><?php echo anchor('tyzen/locations', $this->lang->line('ty_back'));?></span>
<span class="nav"><?php echo anchor('tyzen/cities', $this->lang->line('ty_cities'));?></span>
<div class="validation-error"><?php echo $this->validation->error_string; ?></div>
<?=form_open('tyzen/locations/edit/'.$location['locations_id']);?>
	<table>
		<?php foreach(array_keys($this->config->item('ty_db_fields_locations')) as $field) { ?>
		<tr>
			<td><label for="<?=$field?>"><?=$this->lang->line('ty_'.$field)?></label></td>
			<td><?php echo $location[$field];?></td>
			<td><input id="<?=$field?>" name="<?=$field?>" type="text" value="<?php echo $this->validation->$field;?>" /></td>
		</tr>
		<?php } ?>
		<tr>
			<td><label for="address"><?=$this->lang->line('ty_address')?></label></td>
			<td><?php echo $location['address'];?></td>
			<td><input id="address" name="address" type="text" value="<?php echo $this->validation->address;?>" /></td>
		</tr>
		<tr>
			<td><?=$this->lang->line('ty_phones')?></td>
			<td colspan="2">
				<?php echo field_and_details($location['phones'], $this->lang->line('ty_no_phone'), 'html', 'tel');?>
			</td>
		</tr>
		<tr>
			<td class="add-delete">
				<label for="add_phone"><?=$this->lang->line('ty_add_phone')?></label></td>
			</td>
			<td colspan="2">
				<input id="add_phone" name="add_phone" type="text" value="<?php echo $this->validation->add_phone;?>" />
				
				<label for="add_phone_details" class="details"><?=$this->lang->line('ty_add_phone_details')?></label>
				<input id="add_phone_details" name="add_phone_details" type="text" value="<?php echo $this->validation->add_phone_details;?>" />
			</td>
		</tr>
		<tr>
			<td class="add-delete"><label for="delete_phone"><?=$this->lang->line('ty_delete_phone')?></label></td>
			<td colspan="2">
				<input id="delete_phone" name="delete_phone" type="text" value="<?php echo $this->validation->delete_phone;?>" />
			</td>
		</tr>
		<tr>
			<td><label for="city_id"><?=$this->lang->line('ty_city')?></label></td>
			
			<?php if(empty($city)) { ?>
				<td><?php echo $this->lang->line('ty_no_city');?></td>
			<?php } else {?>
				<td><?php echo display_my_city('html', $city);?></td>
			<?php } ?>
			<td><?php echo cities_drop_down( 'city_id', $available_cities, $this->validation->city_id);?></td>
			</td>
		</tr>
	</table>
	<input name="submit" value="OK" type="submit" accesskey="s" />
</form>
