<span class="nav"><?php echo anchor('tyzen/contacts', $this->lang->line('ty_contacts'));?></span>
<span class="nav"><?php echo anchor('tyzen/locations', $this->lang->line('ty_locations'));?></span>
<span class="nav"><?php echo anchor('tyzen/tags', $this->lang->line('ty_tags'));?></span>
<?=form_open('tyzen/cities');?>
	<label for="searchField"><?=$this->lang->line('ty_search')?>: </label>
	<input id="searchField" name="searchField" type="text" />
	<input name="submit" value="OK" type="submit" />
	<span><?=anchor('tyzen/cities/edit', $this->lang->line('ty_create'))?></span>
</form>

<?php if(!empty($cities)) { ?>
<table>
<?php foreach($cities as $city) { ?>
<tr>
	<td><?php echo anchor('tyzen/cities/edit/'.$city['cities_id'], $this->lang->line('ty_edit'))?></td>
	<td><?php echo anchor('tyzen/cities/delete/'.$city['cities_id'], $this->lang->line('ty_delete'), array("onClick" => "return(confirm('".$this->lang->line('ty_delete')." ?'))"))?></td>
	<td>
		<?php echo space2nbsp( display_my_city( 'html', $city ));?>
	</td>
</tr>
<?php } ?>
</table>
<?php } ?>
