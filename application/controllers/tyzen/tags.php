<?php

class Tags extends Controller {

	function Tags()
	{
		parent::Controller();
		$this->load->helper('url');
		$this->load->helper('tyzen');
		$this->load->config('tyzen');
		$this->lang->load('tyzen');
		$this->load->database();
		$this->load->model('tyzen_model');
	}
	
	function index()
	{
		$tags = $this->tyzen_model->get_tags();
		$tags = array_keys( $tags );
		
		$current_letter = 'a';
		$tags_by_letter = array();
		foreach( $tags as $tag ) {
			if( $tag[0] != $current_letter ) $current_letter = $tag[0];
			$tags_by_letter[$current_letter][] = $tag;
		}
		
		$data['tags_by_letter'] = $tags_by_letter;
		
		$this->load->view('tyzen/header');
		$this->load->view('tyzen/tags/home', $data);
		$this->load->view('tyzen/footer');
	}
	
	function tag( $tag )
	{
		if ($this->input->post('submit'))
		{
			if( $this->input->post('add_contact') AND $this->input->post('add_contact') != 'none' )
			{
				$this->tyzen_model->tag( $this->input->post('add_contact'), $tag );
			}
			if( $this->input->post('delete_contact') AND $this->input->post('delete_contact') != 'none' )
			{
				$this->tyzen_model->untag( $this->input->post('delete_contact'), $tag );
			}
		}
		
		$this->load->helper('form');
		
		$data['tag'] = $tag;
		
		$tagged_contacts = $this->tyzen_model->get_contacts( array('tags'=>$tag), true );
		$data['tagged_contacts'] = $tagged_contacts['contacts'];
		$tagged_contacts_ids = array();
		foreach($tagged_contacts['contacts'] as $contact) $tagged_contacts_ids[] = $contact['contacts_id'];
		
		$available_contacts_tmp = $this->tyzen_model->get_contacts( array(), true );
		// delete tagged contacts
		foreach($available_contacts_tmp['contacts'] as $contact)
			if(!in_array($contact['contacts_id'], $tagged_contacts_ids)) $available_contacts[] = $contact;
		$data['available_contacts'] = $available_contacts;
		
		$this->load->view('tyzen/header');
		$this->load->view('tyzen/tags/tag', $data);
		$this->load->view('tyzen/footer');
	}
	
	function table( $begin = 0, $length = 100 )
	{
		$contacts = $this->tyzen_model->get_contacts( array(), true );
		
		// hack to avoid bug
		for($i=$begin;$i<$begin+$length;$i++) $contacts2[] = $contacts['contacts'][$i];
		$contacts['contacts'] = $contacts2;
		
		foreach($contacts as $key => $value) $data[$key] = $value;
		unset($contacts);
		
		$tags = $this->tyzen_model->get_tags();
		$data['tags'] = array_keys( $tags );
		
		// who's tagged how
		$contact_tags = array();
		$this->db->select( 'contact_id' );
		$this->db->select( 'tag' );
		$this->db->from( $this->config->item('contact_tags','ty_db_tables'));
		$query = $this->db->get();
		if ( $query->num_rows() )
		{
			foreach ( $query->result_array() as $row )
			{
				$contact_tags[$row['contact_id']][] = $row['tag'];
			}
		}
		$data['contact_tags'] = $contact_tags;
		
		$header_data['js_array'] = array('jquery', 'prototype');
		$this->load->view('tyzen/header', $header_data);
		$this->load->view('tyzen/tags/table', $data);
		$this->load->view('tyzen/footer');
	}
}
