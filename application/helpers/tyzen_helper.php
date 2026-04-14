<?php  if (!defined('BASEPATH')) exit('No direct script access allowed');

function help_link()
{
	$ci =& get_instance();
	$ty_uri_string = substr( $ci->uri->uri_string(), strlen('/'.$ci->config->item( 'ty_controllers_dir' )));
	if( substr( $ty_uri_string, 0, 5 ) == '/help' )
	{
		return anchor('tyzen' . substr( $ty_uri_string, 5 ), $ci->lang->line( 'ty_back' ));
	}
	else
	{
		return anchor('tyzen/help' . $ty_uri_string, $ci->lang->line( 'ty_help' ));
	}
}

function array2paragraphs( $array )
{
	$out = '';
	foreach( $array as $line ) $out.= '<p>' . $line . '</p>' . "\n";
	return $out;
}

function space2nbsp( $str )
{
	return str_replace(' ', '&nbsp;', $str);
}

function field_and_details($array, $nothing = '&Oslash;', $output_type = '', $field_type = '')
{
	$unknown = 'unknown field_and_details() type';
	if(empty($array))
	{
		switch( $output_type )
		{
			case 'html':
				return space2nbsp($nothing);
			case 'vcf':
			case 'txt':
				return $nothing;
			default:
				return $unknown;
		}
	}
	else
	{
		$lines = array();
		switch( $output_type )
		{
			case 'html':
				foreach($array as $field => $details)
				{
					if( $field_type == 'tel')
						$lines[] = space2nbsp( $details . ' &raquo; ' ) . phone_number_callable_html( $field );
					else
						$lines[] = space2nbsp( $details . ' &raquo; <strong>' . $field . '</strong>');
				}
				return join($lines, ",&nbsp;");
			case 'vcf':
				foreach($array as $field => $details)
					$lines[] = $details . ': ' . $field;
				return join($lines, ", ");
			case 'txt':
				foreach($array as $field => $details)
					$lines[] = $details . ': ' . $field;
				return join($lines, "\n");
			default:
				return $unknown;
		}
	}
}

function pretty_date( $date )
{
	if ( $date == '0000-00-00' ) return '?';
	$ci =& get_instance();
	$day = substr($date,3,2);
	if($day[0]=='0') $day=substr($day, 1, 1);
	$month_num = substr($date,0,2)-1;
	if ( $month_num == -1 ) return '?';
	$months = array(
		'cal_january',
		'cal_february',
		'cal_march',
		'cal_april',
		'cal_mayl',
		'cal_june',
		'cal_july',
		'cal_august',
		'cal_september',
		'cal_october',
		'cal_november',
		'cal_december',
		);
	return $day . ' ' . $ci->lang->line($months[$month_num]);
}

function how_old($contact, $at_next_birth_date = FALSE)
{
	$year = substr($contact['date_of_birth'],0,4);
	if($year=='0000') return '?';
	else
	{
		$contact_mm_dd = substr($contact['date_of_birth'],5,5);
		$today = date('m-d');
		if(strcmp($today,$contact_mm_dd)>0) $birthday_passed = TRUE;
		else $birthday_passed = FALSE;
		return date('Y')-$year-($birthday_passed?0:1)+($at_next_birth_date?1:0);
	}
}

function locations_drop_down( $name, $available_locations, $selected_location_id = array() )
{
	$ci =& get_instance();
	$options = array();
	$options['none'] = $ci->lang->line('ty_no_location');
	$options_tmp = array();
	foreach( $available_locations['locations'] as $location )
	{
		if( ! empty( $location['city_id'] ))
		{
			$city = $available_locations['cities'][$location['city_id']];
		}
		else
		{
			$city = array();
		}
		$options_tmp[$location['locations_id']] =
			display_my_location( 'dd', $location, array( $location['city_id'] => $city ));
	}
	natcasesort($options_tmp);
	$options = $options + $options_tmp;
	return form_dropdown( $name, $options, $selected_location_id );
}

function cities_drop_down( $name, $available_cities, $selected_city_id = array() )
{
	$ci =& get_instance();
	$options = array();
	$options['none'] = $ci->lang->line('ty_no_city');
	$options_tmp = array();
	foreach( $available_cities as $city )
	{
		$options_tmp[$city['cities_id']] = display_my_city( 'dd', $city );
	}
	natcasesort($options_tmp);
	$options = $options + $options_tmp;
	return form_dropdown( $name, $options, $selected_city_id );
}

function contacts_drop_down( $name, $contacts, $selected_contact = array() )
{
	$ci =& get_instance();
	$options = array();
	$options['none'] = $ci->lang->line('ty_no_contact');
	$options_tmp = array();
	foreach( $contacts as $contact )
	{
		$options_tmp[$contact['contacts_id']] = display_my_contact( $contact );
	}
	natcasesort($options_tmp);
	$options = $options + $options_tmp;
	return form_dropdown( $name, $options, $selected_contact );
}

function display_tags( $tags )
{
	$return = '';
	foreach( $tags as $tag )
	{
		$return.= anchor('tyzen/tags/tag/'.$tag, $tag );
		$return.= ' ';
	}
	return $return;
}

function tag_cloud( $tags, $target_url = false, $jtip_url = false )
{
	// toute la section 'tag cloud' est pompée sur
	// http://www.pckult.net/index.php?Itemid=7&id=551&option=com_content&task=view
	
	$ci =& get_instance();
	
	$max_qty = max(array_values($tags));
	$min_qty = min(array_values($tags));
	
	$spread = $max_qty - $min_qty;
	if ( $spread == 0 ) $spread = 1;
	
	$sizes = array();
	foreach ($tags as $tag => $q) {
		$sizes[$tag] = $q / $spread;
	}
	
	$max_font_size = 500; // max font size in %
	$min_font_size = 100; // min font size in %
	
	$max_color = 15; // max color in hexa
	$min_color = 1;  // min color in hexa
	$hexa = array(0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 'a', 'b', 'c', 'd', 'e', 'f');
	
	$return = '';
	foreach ($tags as $tag => $q) {
		$font_size = floor($min_font_size + $sizes[$tag] * ($max_font_size - $min_font_size));
	##	$color_char = $hexa[floor($min_color + $sizes[$tag] * ($max_color - $min_color))];
	##	$color = '#'.$color_char.$color_char.$color_char;
		$cleaned_tag = clean_tag($tag);
		$return.= '<span';
		$return.= ' style="';
		$return.= 'font-size: ' . $font_size . '%;';
	##	$return.= 'color: ' . $color . ';';
		$return.= '"';
		$return.= ' title="'.$q.' '.$tag.'"';
		$return.= '>';
		if ( $target_url!== false ) $return.= '<a href="' . $target_url . '/' . $cleaned_tag . '">';
		$return.= $tag;
		if ( $target_url!== false ) $return.= '</a>';
		$return.= '</span>';
		$title = join(':',array_merge(tags_from_ci_uri( $ci->uri->segment_array()), array($cleaned_tag)));
		if ( $jtip_url!== false ) $return.= '<a href="'.$jtip_url.'/'.$cleaned_tag.'" class="jTip" id="'.$cleaned_tag.'" name="'.$title.'">?</a>';
		$return.= "\n";
	}
	return $return;
}

function clean_tag($tag)
{
	$cleaned_tag = '';
	for($i=0; $i < strlen($tag); $i++)
	{
		$ord = ord($tag[$i]);
		if($ord==195)
		{
			$i++;
			switch(ord($tag[$i]))
			{
				case 160: $cleaned_tag.= 'a';break;// à
				case 162: $cleaned_tag.= 'a';break;// â
				case 167: $cleaned_tag.= 'c';break;// ç
				case 168: $cleaned_tag.= 'e';break;// è
				case 169: $cleaned_tag.= 'e';break;// é
				case 170: $cleaned_tag.= 'e';break;// ê
				case 171: $cleaned_tag.= 'e';break;// ë
				case 174: $cleaned_tag.= 'i';break;// î
				case 175: $cleaned_tag.= 'i';break;// ï
				case 180: $cleaned_tag.= 'o';break;// ô
				case 185: $cleaned_tag.= 'u';break;// ù
				default: $cleaned_tag.= '('.ord($tag[$i]).')';
			}
		}
		else $cleaned_tag.= $tag[$i];
	}
	return $cleaned_tag;
}

function tags_from_ci_uri( $segments )
{
	$searched_tags = array();
	$offset = 4;
	while( array_key_exists( $offset, $segments ))
	{
		$searched_tags[] = $segments[$offset];
		$offset++;
	}
	return $searched_tags;
}

function tag_crumbs( $searched_tags )
{
	$return = '';
	$ci =& get_instance();
	if(count($searched_tags)>0)
	{
		$return.= anchor( 'tyzen/contacts/search', $ci->lang->line('ty_all'));
		$link = '';
		foreach($searched_tags as $key => $tag)
		{
			$return.= ' &raquo; ';
			if ( $key < count($searched_tags) -1 )
			{
				$link.= '/' . $tag;
				$return.= anchor( 'tyzen/contacts/search' . $link, $tag );
			}
			else $return.= $tag;
			if( $key == count($searched_tags) - 1 )
			{
				$link = anchor('tyzen/tags/tag/'.$tag, $ci->lang->line('ty_edit_this_tag'));
				$return.= '<div class="edit-this-tag">('.$link.')</div>';
			}
		}
		return '<div class="tag_crumbs">'.$return.'</div>';
	}
}

# from http://fr2.php.net/ord
function ordUTF8($c, $index = 0, &$bytes = null)
{
  $len = strlen($c);
  $bytes = 0;

  if ($index >= $len)
    return false;

  $h = ord($c{$index});

  if ($h <= 0x7F) {
    $bytes = 1;
    return $h;
  }
  else if ($h < 0xC2)
    return false;
  else if ($h <= 0xDF && $index < $len - 1) {
    $bytes = 2;
    return ($h & 0x1F) <<  6 | (ord($c{$index + 1}) & 0x3F);
  }
  else if ($h <= 0xEF && $index < $len - 2) {
    $bytes = 3;
    return ($h & 0x0F) << 12 | (ord($c{$index + 1}) & 0x3F) << 6
                             | (ord($c{$index + 2}) & 0x3F);
  }
  else if ($h <= 0xF4 && $index < $len - 3) {
    $bytes = 4;
    return ($h & 0x0F) << 18 | (ord($c{$index + 1}) & 0x3F) << 12
                             | (ord($c{$index + 2}) & 0x3F) << 6
                             | (ord($c{$index + 3}) & 0x3F);
  }
  else
    return false;
}

# http://www.tellinya.com/read/2008/03/05/text-normalization-drifting-utf-8-to-ascii/normalize.txt
function norm($html){
	$translationTable = array();
	//--
	$translationTable[0x00E1] = "a"; $translationTable[0x00C1] = "A"; $translationTable[0x0102] = "A";
	$translationTable[0x0103] = "a"; $translationTable[0x00E2] = "a"; $translationTable[0x00C2] = "A";
	$translationTable[0x00E0] = "a"; $translationTable[0x00C0] = "A"; $translationTable[0x0100] = "A";
	$translationTable[0x0101] = "a"; $translationTable[0x0104] = "A"; $translationTable[0x0105] = "a";
	$translationTable[0x00E5] = "a"; $translationTable[0x00C5] = "A"; $translationTable[0x212B] = "a";
	$translationTable[0x00E3] = "a"; $translationTable[0x00C3] = "A"; $translationTable[0x00E4] = "a";
	$translationTable[0x00C4] = "A"; $translationTable[0x0106] = "C"; $translationTable[0x0107] = "c";
	$translationTable[0x010C] = "C"; $translationTable[0x010D] = "c"; $translationTable[0x00E7] = "c";
	$translationTable[0x00C7] = "C"; $translationTable[0x0108] = "C"; $translationTable[0x0109] = "c";
	$translationTable[0x010A] = "C"; $translationTable[0x010B] = "c"; $translationTable[0xE07D] = "C";
	$translationTable[0x010E] = "D"; $translationTable[0x010F] = "d"; $translationTable[0xE08E] = "d";
	$translationTable[0x0110] = "D"; $translationTable[0x0111] = "d"; $translationTable[0x00D0] = "E";
	$translationTable[0x00F0] = "e"; $translationTable[0x00C9] = "E"; $translationTable[0x00E9] = "e";
	$translationTable[0x0114] = "E"; $translationTable[0x0115] = "e"; $translationTable[0x011A] = "E";
	$translationTable[0x011B] = "e"; $translationTable[0x00CA] = "E"; $translationTable[0x0116] = "E";
	$translationTable[0x0117] = "e"; $translationTable[0x00C8] = "E"; $translationTable[0x00E8] = "e";
	$translationTable[0x0112] = "E"; $translationTable[0x0113] = "e"; $translationTable[0x0118] = "E";
	$translationTable[0x0119] = "e"; $translationTable[0x00CB] = "E"; $translationTable[0x00EB] = "e";
	$translationTable[0x01F5] = "g"; $translationTable[0x01F4] = "G"; $translationTable[0x011E] = "G";
	$translationTable[0x011F] = "g"; $translationTable[0x0122] = "G"; $translationTable[0x0123] = "g";
	$translationTable[0x011C] = "G"; $translationTable[0x011D] = "g"; $translationTable[0x0120] = "G";
	$translationTable[0x0121] = "g"; $translationTable[0xE0DB] = "g"; $translationTable[0x0124] = "H";
	$translationTable[0x0125] = "h"; $translationTable[0x0126] = "H"; $translationTable[0x0127] = "h";
	$translationTable[0x00CD] = "I"; $translationTable[0x00ED] = "i"; $translationTable[0x012C] = "I";
	$translationTable[0x012D] = "i"; $translationTable[0x00CE] = "I"; $translationTable[0x00EE] = "i";
	$translationTable[0x0130] = "I"; $translationTable[0x00CC] = "I"; $translationTable[0x00EC] = "i";
	$translationTable[0x012A] = "I"; $translationTable[0x012B] = "i"; $translationTable[0x0131] = "i";
	$translationTable[0x012E] = "I"; $translationTable[0x012F] = "i"; $translationTable[0x0128] = "I";
	$translationTable[0x0129] = "i"; $translationTable[0x00CF] = "I"; $translationTable[0x00EF] = "i";
	$translationTable[0x0134] = "J"; $translationTable[0x0135] = "j"; $translationTable[0x0136] = "K";
	$translationTable[0x0137] = "k"; $translationTable[0x0139] = "L"; $translationTable[0x013A] = "l";
	$translationTable[0x013D] = "L"; $translationTable[0x013E] = "l"; $translationTable[0x013B] = "L";
	$translationTable[0x013C] = "l"; $translationTable[0xE118] = "l"; $translationTable[0x0141] = "L";
	$translationTable[0x0142] = "l"; $translationTable[0x0143] = "N"; $translationTable[0x0144] = "n";
	$translationTable[0x0147] = "N"; $translationTable[0x0148] = "n"; $translationTable[0x0145] = "N";
	$translationTable[0x0146] = "n"; $translationTable[0x00D1] = "N"; $translationTable[0x00F1] = "n";
	$translationTable[0x014A] = "E"; $translationTable[0x014B] = "e"; $translationTable[0x00D3] = "O";
	$translationTable[0x00F3] = "o"; $translationTable[0x014F] = "o"; $translationTable[0x014E] = "O";
	$translationTable[0x00D4] = "O"; $translationTable[0x00F4] = "o"; $translationTable[0x00D2] = "O";
	$translationTable[0x00F2] = "o"; $translationTable[0xE157] = "O"; $translationTable[0xE158] = "o";
	$translationTable[0x014C] = "O"; $translationTable[0x014D] = "o"; $translationTable[0x00D8] = "O";
	$translationTable[0x00F8] = "o"; $translationTable[0x00D5] = "O"; $translationTable[0x00F5] = "o";
	$translationTable[0x00D6] = "O"; $translationTable[0x00F6] = "o"; $translationTable[0x00DE] = "T";
	$translationTable[0x00FE] = "t"; $translationTable[0x0154] = "R"; $translationTable[0x0155] = "r";
	$translationTable[0x0158] = "R"; $translationTable[0x0159] = "r"; $translationTable[0x0156] = "R";
	$translationTable[0x0157] = "r"; $translationTable[0xE954] = "R"; $translationTable[0x015A] = "S";
	$translationTable[0x015B] = "s"; $translationTable[0x0160] = "S"; $translationTable[0x0161] = "s";
	$translationTable[0x015E] = "S"; $translationTable[0x015F] = "s"; $translationTable[0x015C] = "s";
	$translationTable[0x015D] = "S"; $translationTable[0xE1D2] = "S"; $translationTable[0xE1D3] = "s";
	$translationTable[0x0164] = "T"; $translationTable[0x0165] = "t"; $translationTable[0x0162] = "T";
	$translationTable[0x0163] = "t"; $translationTable[0x0166] = "T"; $translationTable[0x0167] = "t";
	$translationTable[0xE923] = "t"; $translationTable[0xE927] = "u"; $translationTable[0xE928] = "U";
	$translationTable[0x00DA] = "U"; $translationTable[0x00FA] = "u"; $translationTable[0x016C] = "U";
	$translationTable[0x016D] = "u"; $translationTable[0x00DB] = "U"; $translationTable[0x00FB] = "u";
	$translationTable[0x00D9] = "U"; $translationTable[0x00F9] = "u"; $translationTable[0x016A] = "U";
	$translationTable[0x016B] = "u"; $translationTable[0x0172] = "U"; $translationTable[0x0173] = "u";
	$translationTable[0x016E] = "U"; $translationTable[0x016F] = "u"; $translationTable[0x0168] = "U";
	$translationTable[0x0169] = "u"; $translationTable[0x00DC] = "U"; $translationTable[0x00FC] = "u";
	$translationTable[0x0174] = "W"; $translationTable[0x0175] = "w"; $translationTable[0x00DD] = "Y";
	$translationTable[0x00FD] = "y"; $translationTable[0x0176] = "Y"; $translationTable[0x0177] = "y";
	$translationTable[0x00FF] = "y"; $translationTable[0x0178] = "Y"; $translationTable[0x0179] = "Z";
	$translationTable[0x017A] = "z"; $translationTable[0x017D] = "z"; $translationTable[0x017B] = "Z";
	$translationTable[0x017C] = "z"; $translationTable[0xE953] = "z"; $translationTable[0x1E94] = "Z";
	$translationTable[0x00AB] = "\""; $translationTable[0x00BB] = "\""; $translationTable[0x2039] = "\"";
	$translationTable[0x2040] = "\""; $translationTable[0x2329] = "\""; $translationTable[0x2330] = "\"";
	$translationTable[0x2308] = "["; $translationTable[0x2309] = "]"; $translationTable[0x230A] = "[";
	$translationTable[0x230B] = "]"; $translationTable[0x2018] = "'"; $translationTable[0x2019] = "'";
	$translationTable[0x2020] = "'"; $translationTable[0x201C] = "\""; $translationTable[0x201D] = "\"";
	//-- The previously declared unhtmlentities
	// $html = unhtmlentities($html);
	//-- We now begin the conversion
	$ascii_html = "";
	for($i=0;$i<strlen($html);$i++){
		$bytes = 0;
		if(ord($html[$i]) <= (0xFF/2)){
			//-- This is ASCII so we carry on!
			$ascii_html.=$html[$i];
			continue;
		}
		$char = ordUTF8($html,$i,$bytes);
		//-- No length? Funny but let's continue ...
		if(!$bytes){  continue; }
		$i += $bytes-1; // We add bytes-1 as for adds 1 by default!
		if(!isset($translationTable[$char])){
			//-- Not ASCII so we replace it with a space!
			$ascii_html .= " ";
			continue;
		}
		//-- We use the converion table to convert
		$ascii_html .= $translationTable[$char];
	}
	//-- We are ASCII only!
	return $ascii_html;
}

function phone_number_callable($number){
	return str_replace( ' ', '', $number);
}

function phone_number_callable_html($number){
	$callable = phone_number_callable($number);
	return '<a href="wtai://wp/mc;'.$callable.'">'.space2nbsp($number).'</a>';
}

function details_to_type($details){
    switch($details){
    case 'portable': return 'CELL';
    case 'fixe': return 'HOME';
    case 'appart': return 'HOME';
    case 'maison': return 'HOME';
    case 'fax': return 'FAX';
    case 'pro': return 'WORK';
    case 'fixe pro': return 'WORK';
    case 'bureau': return 'WORK';
    case 'boulot': return 'WORK';
    default: return 'OTHER';
    }
}

function location_to_contact_str( $location, $contacts ){
	$ci =& get_instance();
    $ret = '';
    foreach( $contacts['contacts'] as $contacts_id => $contact )
    if(!empty($contact['locations'])) {
        foreach( $contact['locations'] as $locations_id => $details )
        {
            if ( $location['locations_id'] == $locations_id )
                $ret.= ", " . myjoin(' ', array($contact['firstname'], $contact['lastname']));
        }
    }
    if ( $ret == '' ) $ret = $ci->lang->line( 'ty_unknown' );
    return substr($ret, 2);
}

function myjoin( $glue, $array){
    $ret = '';
    foreach( $array as $str )
    if(!empty($str)) $ret.= $str . $glue;
    // remove last ', '
    return substr($ret, 0, -strlen($glue));
}
