<span class="nav"><?php echo anchor('tyzen/contacts', $this->lang->line('ty_contacts'));?></span>
<span class="nav"><?php echo anchor('tyzen/locations', $this->lang->line('ty_locations'));?></span>
<span class="nav"><?php echo anchor('tyzen/tags', $this->lang->line('ty_tags'));?></span>
<p>x Means "has no tag".</p>
<table class="contacts">
<?php
	$line = 0;
	foreach($contacts as $contact) {
		$display_user = space2nbsp( display_my_contact( $contact ));
		$line++;
?><tr<?php echo ($line%2)?' class="odd"':''?> title="<?=$display_user?>">
<td><?php echo (empty($contact_tags[$contact['contacts_id']])?'x ':'').anchor('tyzen/contacts/view/'.$contact['contacts_id'], $display_user )?></td>
	<?php foreach( $tags as $tag ) { ?>
		<?php $tagged = (array_key_exists($contact['contacts_id'],$contact_tags) AND in_array($tag,$contact_tags[$contact['contacts_id']]));?>
		<?php $tagging_data = array('contact_id'=>$contact['contacts_id'], 'tag'=>$tag, 'tagged'=>$tagged);?>
		<td><div id="<?=$contact['contacts_id'].'-'.$tag?>"><?php echo $this->load->view('tyzen/ajax/tagging', $tagging_data, true);
		?></div></td>
	<?php } ?>
</tr>
<?php } ?>
</table>

