<span class="nav"><?php echo anchor('tyzen/contacts/view/'.$contact_id, $this->lang->line('ty_back'));?></span>
<span class="nav"><?php echo anchor('tyzen/contacts/edit/'.($contact_id-1), $this->lang->line('ty_prev'));?></span>
<span class="nav"><?php echo anchor('tyzen/contacts/edit/'.($contact_id+1), $this->lang->line('ty_next'));?></span>
<?php if(empty($contact)) { ?>
	<div class="no-data"><?=$this->lang->line('ty_no_data')?></div>
<? } else { ?>
<div class="validation-error"><?php echo $this->validation->error_string; ?></div>
<?=form_open('tyzen/contacts/edit/'.$contact['contacts_id']);?>
	<?php echo anchor('tyzen/contacts/delete/'.$contact['contacts_id'], $this->lang->line('ty_delete'), array("onClick" => "return(confirm('".$this->lang->line('ty_delete')." ?'))"))?>
	<table class="contact">
		<?php foreach(array_keys($this->config->item('ty_db_fields_contacts')) as $field) { ?>
		<tr>
			<td><label for="<?=$field?>"><?=$this->lang->line('ty_'.$field)?></label></td>
			<td><?php echo $contact[$field];?></td>
			<td><input id="<?=$field?>" name="<?=$field?>" type="text" value="<?php echo $this->validation->$field;?>" /></td>
		</tr>
		<?php } ?>
		<tr>
			<td><label for="date_of_birth"><?=$this->lang->line('ty_date_of_birth')?></label></td>
			<td><?php echo $contact['date_of_birth'];?></td>
			<td><input id="date_of_birth" name="date_of_birth" type="text" value="<?php echo $this->validation->date_of_birth;?>" /></td>
		</tr>
		<tr>
			<td><label for="gender"><?=$this->lang->line('ty_gender')?></label></td>
			<td><?php echo $contact['gender'];?></td>
			<td>
				<?php $options = array(
					'male' => $this->lang->line('ty_male'),
					'female' => $this->lang->line('ty_female'),
					'none' => $this->lang->line('ty_none'),
					); ?>
				<?php echo form_dropdown('gender', $options, $this->validation->gender); ?>
			</td>
		</tr>
		<tr>
			<td><?=$this->lang->line('ty_phones')?></td>
			<td colspan="2"><?php echo field_and_details($contact['phones'], $this->lang->line('ty_no_phone'), 'html', 'tel');?></td>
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
			<td><?=$this->lang->line('ty_emails')?></td>
			<td colspan="2">
				<?php echo field_and_details($contact['emails'], $this->lang->line('ty_no_email'), 'html');?>
			</td>
		</tr>
		<tr>
			<td class="add-delete">
				<label for="add_email"><?=$this->lang->line('ty_add_email')?></label></td>
			</td>
			<td colspan="2">
				<input id="add_email" name="add_email" type="text" value="<?php echo $this->validation->add_email;?>" />
				
				<label for="add_email_details" class="details"><?=$this->lang->line('ty_add_email_details')?></label>
				<input id="add_email_details" name="add_email_details" type="text" value="<?php echo $this->validation->add_email_details;?>" />
			</td>
		</tr>
		<tr>
			<td class="add-delete"><label for="delete_email"><?=$this->lang->line('ty_delete_email')?></label></td>
			<td colspan="2">
				<input id="delete_email" name="delete_email" type="text" value="<?php echo $this->validation->delete_email;?>" />
			</td>
		</tr>
		<tr>
			<td><?=$this->lang->line('ty_locations')?></td>
			<td colspan="2">
				<?php if(empty($contact['locations'])) { ?>
					<ul><li><?php echo $this->lang->line('ty_no_location');?></li></ul>
				<?php } else {?>
				<ul>
					<?php foreach($contact['locations'] as $location_id => $details) { ?>
					<?php $location = $locations[$location_id]; if($details=='') $details='x';?>
					<li>
						<?php echo anchor('tyzen/locations/edit/'.$location_id, $details);?>&nbsp;: 
						<?php echo space2nbsp( display_my_location( 'html', $location, $cities ));?>
					</li>
					<?php } ?>
				</ul>
				<?php } ?>
			</td>
		</tr>
		<tr>
			<td class="add-delete">
				<label for="add_location"><?=$this->lang->line('ty_add_location')?></label></td>
			</td>
			<td colspan="2">
				<?php echo locations_drop_down( 'add_location', $available_locations, 'none');?>
				
				<label for="location_details" class="details"><?=$this->lang->line('ty_location_details')?></label>
				<input id="location_details" name="location_details" type="text" value="<?php echo $this->validation->location_details;?>" />
			</td>
		</tr>
		<tr>
			<td class="add-delete"><label for="delete_location"><?=$this->lang->line('ty_delete_location')?></label></td>
			<td colspan="2">
				<?php echo locations_drop_down( 'delete_location', array('locations'=>$locations,'cities'=>$cities), 'none');?>
			</td>
		</tr>
		<tr>
			<td><?=$this->lang->line('ty_tags')?></td>
			<td colspan="2"><?=display_tags($contact['tags'])?></td>
		</tr>
		<tr>
			<td class="add-delete"><label for="add_tag"><?=$this->lang->line('ty_add_tag')?></label></td>
			<td colspan="2">
				<input id="add_tag" name="add_tag" type="text" value="<?php echo $this->validation->add_tag;?>" />
			</td>
		</tr>
		<tr>
			<td class="add-delete"><label for="delete_tag"><?=$this->lang->line('ty_delete_tag')?></label></td>
			<td colspan="2">
				<input id="delete_tag" name="delete_tag" type="text" value="<?php echo $this->validation->delete_tag;?>" />
			</td>
		</tr>
	</table>
	<input name="submit" value="OK" type="submit" accesskey="s" />
</form>
<? } ?>
