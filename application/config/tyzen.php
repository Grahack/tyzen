<?php  if (!defined('BASEPATH')) exit('No direct script access allowed');


/**
 * folder where we find the controllers
 */
$tmp['controllers_dir'] = 'tyzen';


/**
 * date of birth, gender (male, female, none)
 */
$tmp['db_fields_contacts'] = array('firstname' => 20, 'lastname' => 20);
$tmp['db_fields_search_contacts'] = array('firstname', 'lastname');

/**
 * address, city
 */
$tmp['db_fields_locations'] = array('location_details' => 100);
$tmp['db_fields_search_locations'] = array('address');

/**
 * name, country
 */
$tmp['db_fields_cities'] = array('code' => 40);
$tmp['db_fields_search_cities'] = array('name', 'code');

/**
 * ISO (two letters)
 */
$tmp['db_fields_country'] = array();

$tmp['field_size'] = array(
		'address' => 200,
		'cities' => 30,
		'contact_location_details' => 20,
		'phone' => 20,
		'phone_details' => 20,
		'email_details' => 20,
		'email' => 50,
		'name' => 50,
		'country_id' => 2,
		'relation' => 20,
		'tag' => 40,
	);

$tmp['available_relations'] = array(
	'father',
	'mother',
	'son',
	'daughter',
	'brother',
	'sister',
	'employee',
	);

$tmp['db_tables'] = array(
	'contacts' =>             'tyzen_contacts',
	'contact_auth_id' =>      'tyzen_contact_auth_id',
	'locations' =>            'tyzen_locations',
	'cities' =>               'tyzen_cities',
	'contact_location' =>     'tyzen_contact_location',
	'phones_for_contacts' =>  'tyzen_phones_for_contacts',
	'phones_for_locations' => 'tyzen_phones_for_locations',
	'emails' =>               'tyzen_emails',
	'contact_relations' =>    'tyzen_contact_relations',
	'contact_tags' =>         'tyzen_contact_tags');

foreach($tmp as $key => $value) $config['ty_'.$key] = $value;

function display_my_contact( $contact )
{
	return $contact['lastname'] . ' ' . $contact['firstname'];
}

function sort_my_contacts( $c1, $c2 )
{
	// empty lastnames at the end
	if( $c1['lastname'] == '' AND $c2['lastname'] != '' ) return 1;
	if( $c1['lastname'] != '' AND $c2['lastname'] == '' ) return -1;
	
	// the rest
	$cmp = strcmp($c1['lastname'],$c2['lastname']);
	if ( $cmp == 0 ) return strcmp($c1['firstname'],$c2['firstname']);
	return $cmp;
}

function display_my_location( $type, $location, $cities = array())
{
	$out = '';
	$ci =& get_instance();
	switch ( $type )
	{
	case 'dd' :
		if( ! empty( $location['city_id'] ))
		{
			$out.= display_my_city( $type, $cities[$location['city_id']] );
			$out.= ', ';
		}
		$out.= $location['address'];
		if($location['location_details']) {
			$out.= ' (';
			$out.= $location['location_details'];
			$out.= ')';
		}
		break;
	case 'html' :
		$out.= $location['address'];
		if( ! empty( $location['city_id'] ))
		{
			$out.= ' ';
			$out.= display_my_city( $type, $cities[$location['city_id']] );
			$out.= ' ';
		}
		$out.= ', ';
		$out = space2nbsp($out);
		$out.= field_and_details($location['phones'], $ci->lang->line('ty_no_phone'), $type, 'tel');
		if($location['location_details']) {
			$details = '';
			$details.= '&nbsp;(';
			$details.= $location['location_details'];
			$details.= ')';
			$details = space2nbsp($details);
			$out.= $details;
		}
		break;
	case 'vcf' :
		$out.= $location['address'];
		if( ! empty( $location['city_id'] ))
		{
			$out.= ';';
			$out.= display_my_city( $type, $cities[$location['city_id']] );
		}
		#$out.= field_and_details($location['phones'], $ci->lang->line('ty_no_phone'), $type);
		#if($location['location_details']) {
		#	$out.= ' (';
		#	$out.= $location['location_details'];
		#	$out.= ')';
		#}
		break;
	case 'txt' :
		$out.= $location['address'];
		if( ! empty( $location['city_id'] ))
		{
			$out.= ' ';
			$out.= display_my_city( $type, $cities[$location['city_id']] );
		}
		$out.= "\n";
		$out.= field_and_details($location['phones'], $ci->lang->line('ty_no_phone'), $type);
		if($location['location_details']) {
			$out.= "\n";
			$out.= '(';
			$out.= $location['location_details'];
			$out.= ')';
		}
		break;
	default : $out.= '(unknown display_my_location type)';
	}
	return $out;
}

function sort_my_locations( $l1, $l2 )
{
	$cmp = strcmp($c1['lastname'],$c2['lastname']);
	if ( $cmp == 0 ) return strcmp($c1['firstname'],$c2['firstname']);
	return $cmp;
}

function display_my_city( $type, $city )
{
	$out = '';
	$ci =& get_instance();
	switch ( $type )
	{
	case 'dd' :
		$out.= $city['name'];
		$out.= ' ';
		$out.= $city['code'];
		$out.= ' ';
		$out.= strtoupper($ci->lang->line('country_'.$city['country_id']));
		break;
	case 'html' :
		$out.= $city['code'];
		$out.= ' ';
		$out.= $city['name'];
		$out.= ', ';
		$out.= strtoupper($ci->lang->line('country_'.$city['country_id']));
		break;
	case 'vcf' :
		$out.= $city['name'];
		$out.= ';;';
		$out.= $city['code'];
		$out.= ';';
		$out.= strtoupper($ci->lang->line('country_'.$city['country_id']));
		break;
	case 'txt' :
		$out.= $city['code'];
		$out.= ' ';
		$out.= $city['name'];
		$out.= ' (';
		$out.= strtoupper($ci->lang->line('country_'.$city['country_id']));
		$out.= ')';
		break;
	default : $out.= '(unknown display_my_city type)';
	}
	return $out;
}
