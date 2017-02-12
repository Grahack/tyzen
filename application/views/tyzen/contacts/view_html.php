<span class="nav"><?php echo anchor('tyzen/contacts', $this->lang->line('ty_contacts'));?></span>
<span class="nav"><?php echo anchor('tyzen/locations', $this->lang->line('ty_locations'));?></span>
<span class="nav"><?php echo anchor('tyzen/cities', $this->lang->line('ty_cities'));?></span>
<span class="nav"><?php echo anchor('tyzen/tags', $this->lang->line('ty_tags'));?></span>
<span class="nav"><?php echo anchor('tyzen/contacts/view/'.($contact_id-1), $this->lang->line('ty_prev'));?></span>
<span class="nav"><?php echo anchor('tyzen/contacts/view/'.($contact_id+1), $this->lang->line('ty_next'));?></span>
<span class="nav"><?php echo anchor('tyzen/contacts/view/'.($contact_id).'/vcf', $this->lang->line('ty_vcf'));?></span>
<span class="nav"><?php echo anchor('tyzen/contacts/view/'.($contact_id).'/txt', $this->lang->line('ty_txt'));?></span>
<?php if(empty($contact)) { ?>
	<div class="no-data"><?=$this->lang->line('ty_no_data')?></div>
<?php } else { ?>
<span class="nav"><?php echo anchor('tyzen/contacts/edit/'.$contact['contacts_id'], $this->lang->line('ty_edit'));?></span>
<table class="contact">
	<?php foreach(array_keys($this->config->item('ty_db_fields_contacts')) as $field) { ?>
	<tr>
		<td><?=$this->lang->line('ty_'.$field)?></td>
		<td><?=$contact[$field]?></td>
	</tr>
	<?php } ?>
	<tr>
		<td><?=$this->lang->line('ty_date_of_birth')?></td>
		<td><?=$contact['date_of_birth']?></td>
	</tr>
	<tr>
		<td><?=$this->lang->line('ty_gender')?></td>
		<td><?=$contact['gender']?></td>
	</tr>
	<tr>
		<td><?=$this->lang->line('ty_phones')?></td>
		<td><?php echo field_and_details($contact['phones'], $this->lang->line('ty_no_phone'), 'html', 'tel');?></td>
	</tr>
	<tr>
		<td><?=$this->lang->line('ty_emails')?></td>
		<td><?php echo field_and_details($contact['emails'], $this->lang->line('ty_no_email'), 'html');?></td>
	</tr>
	<tr>
		<td><?=$this->lang->line('ty_locations')?></td>
		<td>
			<?php if(empty($contact['locations'])) { ?>
				<ul><li><?php echo $this->lang->line('ty_no_location');?></li></ul>
			<?php } else {?>
			<ul>
				<?php foreach($contact['locations'] as $location_id => $details) { ?>
				<?php $location = $locations[$location_id]; ?>
				<li>
					<?php $out = '';?>
					<?php $out.= $details;?>
					<?php $out.= ': ';?>
					<?php $out = space2nbsp($out);?>
					<?php $out.= display_my_location( 'html', $location, $cities );?>
					<?php echo $out;?>
				</li>
				<?php } ?>
			</ul>
			<?php } ?>
		</td>
	</tr>
	<tr>
		<td><?=$this->lang->line('ty_tags')?></td>
		<td><?=display_tags($contact['tags'])?></td>
	</tr>
</table>
<?php } ?>
