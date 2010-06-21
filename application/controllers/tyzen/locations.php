<?php

class Locations extends Controller {

	function Locations()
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
		$this->load->model('tyzen_model');
		$data = $this->tyzen_model->get_locations($this->input->post('searchField'));
		
		$header_data['css_array'] = array('autocomplete');
		$header_data['js_array'] = array('jquery', 'dimensions', 'autocomplete');
		$header_data['autocomplete_array'] = array(array('searchField', 'results', 'tyzen/ajax/location_search'));
		$this->load->view('tyzen/header', $header_data);
		$this->load->view('tyzen/locations/home', $data);
		$this->load->view('tyzen/footer');
	}

    function view( $location_id = false, $type = 'html' )
    {
        if( $location_id === false )
        {
            redirect( 'tyzen/locations' );
        }
        else
        {
            $data['location_id'] = $location_id;

            $locations = $this->tyzen_model->get_locations( $location_id );
            $contacts = $this->tyzen_model->get_contacts();
			if(!empty($locations['locations']))
			{
                $data['location'] = $locations['locations'][0];
				unset($locations['locations']);
				$data['cities'] = $locations['cities'];
				unset($locations['cities']);
				$data['contacts'] = $contacts['contacts'];
			}
        }

		switch( $type )
		{
			case 'vcf':
				$this->load->view('tyzen/locations/view_vcf', $data);
				break;
		}
    }
	
	function edit( $location_id = false )
	{
		if( $location_id === false )
		{
			// create an empty location and redirect to the relevant edition page
			// at least one 'set' instruction is needed
			$this->db->set( 'address', '' );
			$this->db->insert( $this->config->item('locations','ty_db_tables') );
			$last_id = $this->db->insert_id();
			redirect( 'tyzen/locations/edit/' . $last_id );
		}
		else
		{
			$this->load->library('validation');
			
			foreach($this->config->item('ty_db_fields_locations') as $field => $max_length )
				$rules[$field] = 'trim|max_length['.$max_length.']|xss_clean';
			$rules['address'] = 'trim|required|max_length['.$this->config->item('address','ty_field_size').']|xss_clean';
			$rules['city_id'] = 'trim|required|xss_clean';
			
			$this->validation->set_rules($rules);
			
			foreach(array_keys($this->config->item('ty_db_fields_locations')) as $field )
				$fields[$field] = $this->lang->line('ty_'.$field);
			$fields['address'] = $this->lang->line('ty_address');
			
			$fields['add_phone'] = $this->lang->line('ty_add_phone');
			$fields['add_phone_details'] = $this->lang->line('ty_add_phone_details');
			$fields['delete_phone'] = $this->lang->line('ty_delete_phone');
			
			$fields['city_id'] = $this->lang->line('ty_city');
			
			$this->validation->set_fields($fields);
			
			if ($this->validation->run() == TRUE)
			{
				if ( $this->input->post( 'city_id' ) == 'none' )
					$city_id = 1;
				else
					$city_id = $this->input->post( 'city_id' );
				
				foreach(array_keys($this->config->item('ty_db_fields_locations')) as $field )
					$this->db->set( $field, $this->input->post( $field ));
				$this->db->set( 'address', $this->input->post( 'address' ));
				$this->db->set( 'city_id', $city_id );
				$this->db->where( 'locations_id', $location_id);
				$this->db->update( $this->config->item('locations','ty_db_tables'));
				
				if (trim($this->input->post('add_phone')) != '')
				{
					$this->db->set( 'location_id', $location_id);
					$this->db->set( 'phones_for_locations', trim($this->input->post('add_phone')));
					$this->db->set( 'phones_for_locations_details', trim($this->input->post('add_phone_details')));
					$this->db->insert( $this->config->item( 'phones_for_locations','ty_db_tables' ));
					
					$this->validation->add_phone = '';
					$this->validation->add_phone_details = '';
				}
				
				if (trim($this->input->post('delete_phone')) != '')
				{
					$this->db->where( 'location_id', $location_id);
					$this->db->where( 'phones_for_locations', trim($this->input->post('delete_phone')));
					$this->db->delete( $this->config->item( 'phones_for_locations','ty_db_tables' ));
					
					$this->validation->delete_phone = '';
				}
			}
			
			$this->load->model('tyzen_model');
			$locations = $this->tyzen_model->get_locations($location_id, true);
			$data['location'] = $locations['locations'][0];
			unset($locations);
			$cities = $this->tyzen_model->get_cities( $data['location']['city_id'] );
			$data['city'] = $cities['cities'][0];
			$cities = $this->tyzen_model->get_cities();
			$data['available_cities'] = $cities['cities'];
			unset($cities);
			
			if ( ! $this->input->post('submit'))
			{
				foreach(array_keys($this->config->item('ty_db_fields_locations')) as $field )
					$this->validation->$field = $data['location'][$field];
				$this->validation->address = $data['location']['address'];
				$this->validation->city_id = $data['location']['city_id'];
			}
		}
		$this->load->view('tyzen/header');
		$this->load->view('tyzen/locations/edit', $data);
		$this->load->view('tyzen/footer');
	}
	
	function delete( $location_id = false )
	{
		if( $location_id !== false )
		{
			$this->db->where( 'locations_id', $location_id );
			$this->db->delete( $this->config->item('locations','ty_db_tables') );
			redirect( 'tyzen/locations' );
		}
	}
}
