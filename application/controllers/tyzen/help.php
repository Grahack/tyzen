<?php

class Help extends Controller {

	function Help()
	{
		parent::Controller();
		$this->load->helper('url');
		$this->load->helper('tyzen');
		$this->load->config('tyzen');
		$this->lang->load('tyzen');
	}
	
	function _remap()
	{
		$uri = $this->uri->uri_string();
		$ctrlr_dir = $this->config->item( 'ty_controllers_dir' );
		$ty_uri_string = substr( $uri, strlen( '/' . $ctrlr_dir ));
		
		$available_help_files = array(
			'/help/contacts/search',
			'/help/contacts',
			);
		$view = '/help/unknown';
		foreach( $available_help_files as $help_file )
		{
			if( substr( $ty_uri_string, 0, strlen( $help_file )) == $help_file )
			{
				$view = $help_file;
				break;
			}
		}
		
		$help_header_data['help_for'] = substr( $ty_uri_string, 6 );
		
		$this->lang->load('tyzen_help');
		$help_data['lang'] = $this->lang->line( 'ty_' . $view );
		
		$this->load->view( 'tyzen/header' );
		$this->load->view( 'tyzen/help/help_header', $help_header_data );
		$this->load->view( 'tyzen' . $view, $help_data );
		$this->load->view( 'tyzen/footer' );
	}
}
