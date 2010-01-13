<?php
	$html_id = $contact_id.'-'.$tag;
	$ci_uri = 'tyzen/ajax/tagging/'.$contact_id.'/'.urlencode($tag).'/'.($tagged?'untag':'tag');
	$attributes = array( 'onclick'=>
		"new Ajax.Updater('".$html_id."','".site_url($ci_uri)."'); return false" );
?><span class="<?=($tagged?'tagged':'untagged');?>"><?=anchor( '#', $tag, $attributes );?></span>
