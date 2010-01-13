<span class="nav"><?php echo anchor('tyzen/contacts', $this->lang->line('ty_contacts'));?></span>
<span class="nav"><?php echo anchor('tyzen/locations', $this->lang->line('ty_locations'));?></span>
<span class="nav"><?php echo anchor('tyzen/tags/table', $this->lang->line('ty_tags_table'));?></span>
<div class="tags-list">
<?php foreach( $tags_by_letter as $letter => $tags ) { ?>
<div>
	<span class="letter"><?=strtoupper($letter)?></span>
	<?php foreach( $tags as $tag ) { ?>
		<span><?=anchor('tyzen/tags/tag/'.$tag, $tag)?></span>
	<?php } ?>
</div>
<?php } ?>
</div>
