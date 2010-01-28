<?php
if(empty($contact))
{
	header(404);
}
else
{
	header('Content-type: text/plain');?>
BEGIN:VCARD
VERSION:3.0
X-PERSONID:<?=$contact['contacts_id']?><?="\n"?>
FN:<?=$contact['firstname']?><?=(empty($contact['firstname'])?'':' ')?><?=$contact['lastname']?><?="\n"?>
<?php if(!empty($contact['phones']))
{
	foreach($contact['phones'] as $phone => $details)
	{
		$out = '';
		$out.= 'TEL;TYPE='.($details=='portable'?'MOBILE':'OTHER');
		$out.= ',VOICE:';
		$out.= phone_number_callable($phone);
		echo $out . "\n";
    }
}?>
<?php if(!empty($contact['locations']))
{
	foreach($contact['locations'] as $location_id => $location_details)
	{
        foreach($locations[$location_id]['phones'] as $phone => $phone_details)
        {
            $out = '';
            $out.= 'TEL;TYPE='.($phone_details=='fixe'?'HOME':$location_details.$phone_details);
            $out.= ',VOICE:';
            $out.= phone_number_callable($phone);
            echo $out . "\n";
        }
	}
}?>
<?php if(!empty($contact['emails']))
{
	foreach($contact['emails'] as $email => $details)
	{
		$out = '';
		$out.= 'EMAIL;TYPE='.($details=='perso'?'HOME':'OTHER');
		$out.= ':';
		$out.= $email;
		echo $out . "\n";
	}
}?>
X-SEND2VOICEMAIL:0
REV:<?= date('Ymd\THis\Z'); ?><?="\n"?>
END:VCARD
<?php } ?>
<?php if (false) print_r($contact);?>
