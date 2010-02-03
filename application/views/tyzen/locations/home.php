<span class="nav"><?php echo anchor('tyzen/contacts', $this->lang->line('ty_contacts'));?></span>
<span class="nav"><?php echo anchor('tyzen/cities', $this->lang->line('ty_cities'));?></span>
<span class="nav"><?php echo anchor('tyzen/tags', $this->lang->line('ty_tags'));?></span>
<?=form_open('tyzen/locations');?>
	<label for="searchField"><?=$this->lang->line('ty_search')?>: </label>
	<input id="searchField" name="searchField" type="text" />
	<input name="submit" value="OK" type="submit" />
	<span><?=anchor('tyzen/locations/edit', $this->lang->line('ty_create'))?></span>
</form>

<?php if(!empty($locations)) { ?>
<table>
<?php foreach($locations as $location) { ?>
<tr>
	<td><?php echo anchor('tyzen/locations/view/'.$location['locations_id'].'/vcf', $this->lang->line('ty_vcf'))?></td>
	<td><?php echo anchor('tyzen/locations/edit/'.$location['locations_id'], $this->lang->line('ty_edit'))?></td>
	<td><?php echo anchor('tyzen/locations/delete/'.$location['locations_id'], $this->lang->line('ty_delete'), array("onClick" => "return(confirm('".$this->lang->line('ty_delete')." ?'))"))?></td>
	<td>
		<?php $out = '';?>
		<?php $out.= display_my_location( 'html', $location, $cities );?>
		<?php echo space2nbsp($out);?>
	</td>
</tr>
<?php } ?>
</table>
<?php } ?>
