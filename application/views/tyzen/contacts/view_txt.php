<?php
if(empty($contact))
{
	header(404);
}
else
{
	header('Content-type: text/plain');
	foreach(array_keys($this->config->item('ty_db_fields_contacts')) as $field)
	{
?><?=$contact[$field]?> <?php } ?>


<?=$contact['gender']?>, <?=$contact['date_of_birth']?>


** <?=$this->lang->line('ty_phones')?> **

<?php echo field_and_details($contact['phones'], $this->lang->line('ty_no_phone'), 'txt');?>


** <?=$this->lang->line('ty_emails')?> **

<?php echo field_and_details($contact['emails'], $this->lang->line('ty_no_email'), 'txt');?>


** <?=$this->lang->line('ty_locations')?> **

<?php if(empty($contact['locations'])) {
	echo $this->lang->line('ty_no_location') . "\n\n";
} else {
	foreach($contact['locations'] as $location_id => $details) {
		$location = $locations[$location_id];
		$out = '* ' . $details . "\n";
		$out.= display_my_location( 'txt', $location, $cities );
		echo $out . "\n\n";
	}
} ?>
** <?=$this->lang->line('ty_tags')?> **

<?php foreach($contact['tags'] as $tag) echo $tag . ' '?>
<?php } ?>
