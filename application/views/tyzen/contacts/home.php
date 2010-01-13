<span class="nav"><?php echo anchor('tyzen/locations', $this->lang->line('ty_locations'));?></span>
<span class="nav"><?php echo anchor('tyzen/cities', $this->lang->line('ty_cities'));?></span>
<span class="nav"><?php echo anchor('tyzen/tags', $this->lang->line('ty_tags'));?></span>
<?=form_open('tyzen/contacts/search');?>
	<label for="searchField"><?=$this->lang->line('ty_search')?>: </label>
	<input id="searchField" name="searchField" type="text" />
	<input name="submit" value="OK" type="submit" />
	<span><?=anchor('tyzen/contacts/edit', $this->lang->line('ty_create'))?></span>
</form>

<?php if(!empty($tags)) { ?>
	<div class="cloud"><?=tag_cloud( $tags, site_url( 'tyzen/contacts/search' ), site_url( 'tyzen/ajax/contacts_by_tags' ));?></div>
<?php } ?>

<?php if(!empty($soon_birthdays)) { ?>
<h2><?=$this->lang->line('ty_birthdays')?></h2>
<?php foreach($soon_birthdays as $date => $contacts) { ?>
	<h3><?php echo pretty_date($date);?></h3>
	<ul>
	<?php foreach($contacts as $contact) { ?>
		<li><?=anchor('tyzen/contacts/view/' . $contact['contacts_id'],
			display_my_contact( $contact ),
			array( 'class' => 'birthday' ))?>
		<?=how_old($contact, TRUE) . ' ' . $this->lang->line('ty_years');?></li>
	<?php } ?>
	</ul>
<?php } ?>
<?php } ?>
