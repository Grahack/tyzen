<?php

class Contacts extends Controller {

	function Contacts()
	{
		parent::Controller();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->helper('tyzen');
		$this->load->config('tyzen');
		$this->lang->load('country');
		$this->lang->load('tyzen');
		$this->load->database();
		$this->load->model('tyzen_model');
	}
	
	function index()
	{
		$data['tags'] = $this->tyzen_model->get_tags();
		
		$this->lang->load('calendar');
		
		$data['soon_birthdays'] = $this->tyzen_model->get_soon_birthdays();
		
		$header_data['css_array'] = array('autocomplete', 'jtip/jtip');
		$header_data['js_array'] = array('jquery', 'dimensions', 'autocomplete', 'jtip/jtip');
		$header_data['autocomplete_array'] = array(array('searchField', 'results', 'tyzen/ajax/contact_search'));
		$this->load->view('tyzen/header', $header_data);
		$this->load->view('tyzen/contacts/home', $data);
		$this->load->view('tyzen/footer');
	}
	
	function search()
	{
		$searched_tags = tags_from_ci_uri($this->uri->segment_array());
		$data['searched_tags'] = $searched_tags;
		
		$data['tags'] = $this->tyzen_model->get_tags( $searched_tags );
		
		$search_array = array();
		if($this->input->post('searchField') != '') $search_array['str'] = $this->input->post('searchField');
		if(!empty($searched_tags)) $search_array['tags'] = $searched_tags;
		
		$contacts = $this->tyzen_model->get_contacts( $search_array );
		# this is ugly as contacts, locations and cities are populated
		# in a kind of a mysterious way
		foreach($contacts as $key => $value) $data[$key] = $value;
		unset($contacts);
		
		$header_data['css_array'] = array('autocomplete', 'jtip/jtip');
		$header_data['js_array'] = array('jquery', 'dimensions', 'autocomplete', 'jtip/jtip');
		$header_data['autocomplete_array'] = array(array('searchField', 'results', 'tyzen/ajax/contact_search/'.join('/',$searched_tags).'/'));
		$this->load->view('tyzen/header', $header_data);
		$this->load->view('tyzen/contacts/search', $data);
		$this->load->view('tyzen/footer');
	}
	
	function view( $contact_id = false, $type = 'html' )
	{
		if( $contact_id === false )
		{
			redirect( 'tyzen/contacts' );
		}
		else
		{
			$data['contact_id'] = $contact_id;
			
			$contacts = $this->tyzen_model->get_contacts(array('id'=>$contact_id));
			if(!empty($contacts['contacts']))
			{
				$data['contact'] = $contacts['contacts'][0];
				unset($contacts['contacts']);
				$data['locations'] = $contacts['locations'];
				unset($contacts['locations']);
				$data['cities'] = $contacts['cities'];
				unset($contacts['cities']);
				$data['available_locations'] = $this->tyzen_model->get_locations();
			}
		}
		
		switch( $type )
		{
			case 'html':
				$this->load->view('tyzen/header');
				$this->load->view('tyzen/contacts/view_html', $data);
				$this->load->view('tyzen/footer');
				break;
			case 'vcf':
				$this->load->view('tyzen/contacts/view_vcf', $data);
				break;
			case 'txt':
				$this->load->view('tyzen/contacts/view_txt', $data);
				break;
		}
	}
	
	function edit( $contact_id = false )
	{
		if( $contact_id === false )
		{
			// create an empty contact and redirect to the relevant edition page
			$this->db->set( 'date_of_birth', '0000-00-00' );
			$this->db->set( 'gender', 'none' );
			$this->db->insert( $this->config->item('contacts','ty_db_tables') );
			$last_id = $this->db->insert_id();
			redirect( 'tyzen/contacts/edit/' . $last_id );
		}
		else
		{
			$data['contact_id'] = $contact_id;
			
			$this->load->library('validation');
			
			foreach($this->config->item('ty_db_fields_contacts') as $field => $max_length )
				$rules[$field] = 'trim|max_length['.$max_length.']|xss_clean';
			$rules['date_of_birth'] = "trim|xss_clean";
			$rules['gender'] = "trim|xss_clean";
			
			$rules['add_tag'] = "trim|max_length[".$this->config->item('tag','ty_field_size')."]|xss_clean";
			$rules['delete_tag'] = "trim|max_length[".$this->config->item('tag','ty_field_size')."]|xss_clean";
			
			$this->validation->set_rules($rules);
			
			foreach(array_keys($this->config->item('ty_db_fields_contacts')) as $field )
				$fields[$field] = $this->lang->line('ty_'.$field);
			$fields['date_of_birth'] = $this->lang->line('ty_date_of_birth');
			$fields['gender'] = $this->lang->line('ty_gender');
			
			$fields['add_phone'] = $this->lang->line('ty_add_phone');
			$fields['add_phone_details'] = $this->lang->line('ty_add_phone_details');
			$fields['delete_phone'] = $this->lang->line('ty_delete_phone');
			
			$fields['add_email'] = $this->lang->line('ty_add_email');
			$fields['add_email_details'] = $this->lang->line('ty_add_email_details');
			$fields['delete_email'] = $this->lang->line('ty_delete_email');
			
			$fields['add_tag'] = $this->lang->line('ty_add_tag');
			$fields['delete_tag'] = $this->lang->line('ty_delete_tag');
			
			$fields['location_details'] = $this->lang->line('ty_location_details');
			
			$this->validation->set_fields($fields);
			
			if ($this->validation->run() == TRUE)
			{
				foreach(array_keys($this->config->item('ty_db_fields_contacts')) as $field )
					$this->db->set( $field, $this->input->post( $field ));
				$this->db->set( 'date_of_birth', $this->input->post( 'date_of_birth' ));
				$this->db->set( 'gender', $this->input->post( 'gender' ));
				$this->db->where( 'contacts_id', $contact_id);
				$this->db->update( $this->config->item('contacts','ty_db_tables'));
				
				if ($this->input->post('add_location') != 'none')
				{
					$this->db->set( 'contact_id', $contact_id);
					$this->db->set( 'location_id', $this->input->post( 'add_location' ));
					$this->db->set( 'location_details', $this->input->post( 'location_details' ));
					$this->db->insert( $this->config->item( 'contact_location','ty_db_tables' ));
					
					$this->validation->location_details = '';
				}
				
				if ($this->input->post('delete_location') != 'none')
				{
					$this->db->where( 'contact_id', $contact_id);
					$this->db->where( 'location_id', $this->input->post( 'delete_location' ));
					$this->db->delete( $this->config->item( 'contact_location','ty_db_tables' ));
					
					$this->validation->location_details = '';
				}
				
				if (trim($this->input->post('add_tag')) != '')
				{
					$tag_input = explode(',', $this->input->post('add_tag'));
					foreach( $tag_input as $tag )
					{
						$this->tyzen_model->tag( $contact_id, trim( $tag ));
					}
					$this->validation->add_tag = '';
				}
				
				if (trim($this->input->post('delete_tag')) != '')
				{
					$this->tyzen_model->untag( $contact_id, $this->input->post( 'delete_tag' ));
					$this->validation->delete_tag = '';
				}
				
				if (trim($this->input->post('add_phone')) != '')
				{
					$this->db->set( 'contact_id', $contact_id);
					$this->db->set( 'phones_for_contacts', trim($this->input->post('add_phone')));
					$this->db->set( 'phones_for_contacts_details', trim($this->input->post('add_phone_details')));
					$this->db->insert( $this->config->item( 'phones_for_contacts','ty_db_tables' ));
					
					$this->validation->add_phone = '';
					$this->validation->add_phone_details = '';
				}
				
				if (trim($this->input->post('delete_phone')) != '')
				{
					$this->db->where( 'contact_id', $contact_id);
					$this->db->where( 'phones_for_contacts', trim($this->input->post('delete_phone')));
					$this->db->delete( $this->config->item( 'phones_for_contacts','ty_db_tables' ));
					
					$this->validation->delete_phone = '';
				}
				
				if (trim($this->input->post('add_email')) != '')
				{
					$this->db->set( 'contact_id', $contact_id);
					$this->db->set( 'email', trim($this->input->post('add_email')));
					$this->db->set( 'email_details', trim($this->input->post('add_email_details')));
					$this->db->insert( $this->config->item( 'emails','ty_db_tables' ));
					
					$this->validation->add_email = '';
					$this->validation->add_email_details = '';
				}
				
				if (trim($this->input->post('delete_email')) != '')
				{
					$this->db->where( 'contact_id', $contact_id);
					$this->db->where( 'email', trim($this->input->post('delete_email')));
					$this->db->delete( $this->config->item( 'emails','ty_db_tables' ));
					
					$this->validation->delete_email = '';
				}
			}
			
			$contacts = $this->tyzen_model->get_contacts(array('id'=>$contact_id));
			if($contacts['contacts'])
			{
				$data['contact'] = $contacts['contacts'][0];
				unset($contacts['contacts']);
				$data['locations'] = $contacts['locations'];
				unset($contacts['locations']);
				$data['cities'] = $contacts['cities'];
				unset($contacts['cities']);
				$data['available_locations'] = $this->tyzen_model->get_locations();
			
				// populate fields
				if ( ! $this->input->post('submit'))
				{
					foreach(array_keys($this->config->item('ty_db_fields_contacts')) as $field )
						$this->validation->$field = $data['contact'][$field];
					$this->validation->date_of_birth = $data['contact']['date_of_birth'];
					$this->validation->gender = $data['contact']['gender'];
				}
			}
		}
		
		$header_data['css_array'] = array('autocomplete');
		$header_data['js_array'] = array('jquery', 'dimensions', 'autocomplete');
		$header_data['autocomplete_array'] = array(array('add_tag', 'results', 'tyzen/ajax/tag_search'));
		$this->load->view('tyzen/header', $header_data);
		$this->load->view('tyzen/contacts/edit', $data);
		$this->load->view('tyzen/footer');
	}
	
	function delete( $contact_id = false )
	{
		if( $contact_id !== false )
		{
			$this->db->where( 'contacts_id', $contact_id );
			$this->db->delete( $this->config->item('contacts','ty_db_tables') );
			redirect( 'tyzen/contacts' );
		}
	}
	
	function vcf( $contact_id = false )
	{
		if( $contact_id === false )
		{
			redirect( 'tyzen/contacts' );
		}
		else
		{
			$data['contact_id'] = $contact_id;
			
			$contacts = $this->tyzen_model->get_contacts(array('id'=>$contact_id));
			if(!empty($contacts['contacts']))
			{
				$data['contact'] = $contacts['contacts'][0];
				unset($contacts['contacts']);
				$data['locations'] = $contacts['locations'];
				unset($contacts['locations']);
				$data['cities'] = $contacts['cities'];
				unset($contacts['cities']);
				$data['available_locations'] = $this->tyzen_model->get_locations();
			}
		}
		$this->load->view('tyzen/header');
		$this->load->view('tyzen/contacts/view', $data);
		$this->load->view('tyzen/footer');
	}
}

