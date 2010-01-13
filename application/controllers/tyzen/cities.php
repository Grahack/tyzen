<?php

class Cities extends Controller {

	function Cities()
	{
		parent::Controller();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->helper('tyzen');
		$this->load->config('tyzen');
		$this->lang->load('country');
		$this->lang->load('tyzen');
		$this->load->database();
	}
	
	function index()
	{
		$this->load->model('tyzen_model');
		$data = $this->tyzen_model->get_cities($this->input->post('searchField'));
		
		$header_data['css_array'] = array('autocomplete');
		$header_data['js_array'] = array('jquery', 'dimensions', 'autocomplete');
		$header_data['autocomplete_array'] = array(array('searchField', 'results', 'tyzen/ajax/city_search'));
		$this->load->view('tyzen/header', $header_data);
		$this->load->view('tyzen/cities/home', $data);
		$this->load->view('tyzen/footer');
	}
	
	function edit( $city_id = false )
	{
		if( $city_id === false )
		{
			// create an empty city and redirect to the relevant edition page
			// at least one 'set' instruction is needed
			$this->db->set( 'name', '' );
			$this->db->insert( $this->config->item('cities','ty_db_tables') );
			$last_id = $this->db->insert_id();
			redirect( 'tyzen/cities/edit/' . $last_id );
		}
		else
		{
			$this->load->library('validation');
			
			foreach($this->config->item('ty_db_fields_cities') as $field => $max_length )
				$rules[$field] = 'trim|max_length['.$max_length.']|xss_clean';
			$rules['name'] = 'trim|required|max_length['.$this->config->item('name','ty_field_size').']|xss_clean';
			$rules['country_id'] = 'trim|max_length[2]|min_length[2]|required|xss_clean';
			
			$this->validation->set_rules($rules);
			
			foreach(array_keys($this->config->item('ty_db_fields_cities')) as $field )
				$fields[$field] = $this->lang->line('ty_'.$field);
			$fields['name'] = $this->lang->line('ty_name');
			
			$this->validation->set_fields($fields);
			
			if ($this->validation->run() == TRUE)
			{
				foreach(array_keys($this->config->item('ty_db_fields_cities')) as $field )
					$this->db->set( $field, $this->input->post( $field ));
				$this->db->set( 'name', $this->input->post( 'name' ));
				$this->db->set( 'country_id', $this->input->post( 'country_id' ));
				$this->db->where( 'cities_id', $city_id);
				$this->db->update( $this->config->item('cities','ty_db_tables'));
			}
			
			$this->load->model('tyzen_model');
			$cities = $this->tyzen_model->get_cities($city_id);
			$data['city'] = $cities['cities'][0];
			
			if ( ! $this->input->post('submit'))
			{
				foreach(array_keys($this->config->item('ty_db_fields_cities')) as $field )
					$this->validation->$field = $data['city'][$field];
				$this->validation->name = $data['city']['name'];
				$this->validation->country_id = $data['city']['country_id'];
			}
		}
		$this->load->view('tyzen/header');
		$this->load->view('tyzen/cities/edit', $data);
		$this->load->view('tyzen/footer');
	}
	
	function delete( $city_id = false )
	{
		if( $city_id !== false )
		{
			$this->db->where( 'cities_id', $city_id );
			$this->db->delete( $this->config->item('cities','ty_db_tables') );
			redirect( 'tyzen/cities' );
		}
	}
}
