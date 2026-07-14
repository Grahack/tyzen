<span class="nav"><?php echo anchor('tyzen/contacts', $this->lang->line('ty_contacts'));?></span>
<span class="nav"><?php echo anchor('tyzen/cities', $this->lang->line('ty_cities'));?></span>
<span class="nav"><?php echo anchor('tyzen/locations', $this->lang->line('ty_locations'));?></span>
<span class="nav"><?php echo anchor('tyzen/tags', $this->lang->line('ty_tags'));?></span>
<?=form_open('tyzen/contacts/search/'.join('/',$searched_tags));?>
	<label for="searchField"><?=$this->lang->line('ty_search')?>: </label>
	<input id="searchField" name="searchField" type="text" />
	<input name="submit" value="OK" type="submit" />
	<span><?=anchor('tyzen/contacts/edit', $this->lang->line('ty_create'))?></span>
</form>
<?php echo tag_crumbs( $searched_tags );?>
<?php if(!empty($tags)) { ?>
	<div class="cloud"><?=tag_cloud( $tags, site_url( 'tyzen/contacts/search/'.join('/',$searched_tags)), site_url( 'tyzen/ajax/contacts_by_tags/'.join('/',$searched_tags)));?></div>
<?php } ?>

<?php if(empty($contacts)) { ?>
	<?php if($this->input->post('submit') != '') { ?>
		<div class="no-data"><?=$this->lang->line('ty_no_data')?></div>
	<?php } ?>
<?php } else { ?>
<table class="contacts">
<?php $line = 0; foreach($contacts as $contact) { $line++;?>
<tr<?php echo ($line%2)?' class="odd"':''?>>
	<td><?php echo anchor('tyzen/contacts/view/'.$contact['contacts_id'], space2nbsp( display_my_contact( $contact )))?>
        (<?php echo anchor('tyzen/contacts/edit/'.$contact['contacts_id'], 'edit')?>)</td>
	<td><?php echo $contact['date_of_birth']?></td>
	<td><?php echo $contact['gender']?></td>
	<td><?php echo field_and_details($contact['phones'], $this->lang->line('ty_no_phone'), 'html', 'tel');?></td>
	<td><?php echo field_and_details($contact['emails'], $this->lang->line('ty_no_email'), 'html');?></td>
	<td>
		<?php if(empty($contact['locations'])) { ?>
			<?php echo $this->lang->line('ty_no_location');?>
		<?php } else {?>
		<ul>
			<?php foreach($contact['locations'] as $location_id => $details) { ?>
			<?php $location = $locations[$location_id]; ?>
			<li>
				<?php $out = '';?>
				<?php $out.= $details;?>
				<?php $out.= ': ';?>
				<?php $out.= display_my_location( 'html', $location, $cities );?>
				<?php echo space2nbsp($out);?>
			</li>
			<?php } ?>
		</ul>
		<?php } ?>
	</td>
</tr>
<?php } ?>
</table>
<?php } ?>
<div class="email-contacts">
<?php
	$emails = array();
	foreach( $contacts as $contact )
		foreach( array_keys( $contact[ 'emails' ]) as $email)
			$emails[] = $email;
	echo '<a href="mailto:'.join(',',$emails).'">' . $this->lang->line('ty_email_contacts') . '</a>';
?>
</div>
