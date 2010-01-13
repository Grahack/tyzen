<span class="nav"><?php echo anchor('tyzen/contacts', $this->lang->line('ty_contacts'));?></span>
<span class="nav"><?php echo anchor('tyzen/locations', $this->lang->line('ty_locations'));?></span>
<span class="nav"><?php echo anchor('tyzen/tags', $this->lang->line('ty_tags'));?></span>
<h2><?=$tag?></h2>

<?=form_open('tyzen/tags/tag/'.$tag);?>
	<table>
		<tr>
			<td><?=$this->lang->line('ty_contacts')?></td>
			<td>
				<ul>
				<?php foreach( $tagged_contacts as $contact ) { ?>
					<li><?=anchor('tyzen/contacts/view/'.$contact['contacts_id'], display_my_contact( $contact ))?></li>
				<?php } ?>
				</ul>
			</td>
		</tr>
		<tr>
			<td class="add-delete">
				<label for="add_contact"><?=$this->lang->line('ty_add_contact')?></label></td>
			</td>
			<td>
				<?php echo contacts_drop_down( 'add_contact', $available_contacts )?>
			</td>
		</tr>
		<tr>
			<td class="add-delete"><label for="delete_contact"><?=$this->lang->line('ty_delete_contact')?></label></td>
			<td>
				<?php echo contacts_drop_down( 'delete_contact', $tagged_contacts )?>
			</td>
		</tr>
	</table>
	<input name="submit" value="OK" type="submit" accesskey="s" />
</form>
