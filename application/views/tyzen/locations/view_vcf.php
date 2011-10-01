<?php
if(empty($location))
{
	header(404);
}
else
{
	header('Content-type: text/plain');?>
BEGIN:VCARD
VERSION:3.0
FN:<?=myjoin(' ', array(location_to_contact_str($location, $contacts), '(' . $location['address'] . ')' . "\n"))?>
<?php if(!empty($location['phones']))
{
	foreach($location['phones'] as $phone => $details)
	{
		$out = '';
		$out.= 'TEL;TYPE='.details_to_type($details);
		$out.= ',VOICE:';
		$out.= phone_number_callable($phone);
		echo $out . "\n";
    }
}?>
X-SEND2VOICEMAIL:0
REV:<?= date('Ymd\THis\Z'); ?><?="\n"?>
END:VCARD
<?php } ?>
<?php if (false) {print_r($location);print_r($cities);}?>
