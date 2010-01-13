<?php
# http://en.wikipedia.org/wiki/VCard
# http://www.imc.org/pdi/vcard-21.txt
// BEGIN:VCARD
// VERSION:2.1
// N:Gump;Forrest
// FN:Forrest Gump
// ORG:Bubba Gump Shrimp Co.
// TITLE:Shrimp Man
// TEL;WORK;VOICE:(111) 555-1212
// TEL;HOME;VOICE:(404) 555-1212
// ADR;WORK:;;100 Waters Edge;Baytown;LA;30314;United States of America
// LABEL;WORK;ENCODING=QUOTED-PRINTABLE:100 Waters Edge=0D=0ABaytown, LA 30314=0D=0AUnited States of America
// ADR;HOME:;;42 Plantation St.;Baytown;LA;30314;United States of America
// LABEL;HOME;ENCODING=QUOTED-PRINTABLE:42 Plantation St.=0D=0ABaytown, LA 30314=0D=0AUnited States of America
// EMAIL;PREF;INTERNET:forrestgump@walladalla.com
// REV:20080424T195243Z
// END:VCARD
if(empty($contact))
{
	header(404);
}
else
{
	header('Content-type: text/plain');?>
BEGIN:VCARD
VERSION:2.1
N:<?=$contact['firstname']?>;<?=$contact['lastname']?><?="\n"?>
NICKNAME:?
<?php if(!empty($contact['phones']))
{
	foreach($contact['phones'] as $phone => $details)
	{
		$out = '';
		$out.= 'TEL;'.($details=='portable'?'CELL':'OTHER');
		$out.= ';VOICE:';
		$out.= $phone;
		echo $out . "\n";
	}
}?>
<?php if(!empty($contact['locations']))
{
	foreach($contact['locations'] as $location_id => $details)
	{
		$location = $locations[$location_id];
		$out = '';
		$out.= 'ADR;'.($details=='maison'?'HOME:':'OTHER:');
		$out.= ';;';
		$out.= display_my_location( 'vcf', $location, $cities );
		echo $out . "\n";
	}
}?>
REV:20081122T235056Z
END:VCARD
<?php if (false) { ?>
<?=$contact['date_of_birth']?><?="\n"?>
<?=$contact['gender']?><?="\n"?>
<?php echo field_and_details($contact['phones'], $this->lang->line('ty_no_phone'), 'vcf');?><?="\n"?>
<?php echo field_and_details($contact['emails'], $this->lang->line('ty_no_email'), 'vcf');?><?="\n"?>
<?php } ?>
<?php } ?>
