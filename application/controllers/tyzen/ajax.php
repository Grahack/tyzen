<?php

class Ajax extends Controller {

	function Ajax()
	{
		parent::Controller();
	}
	
	function contact_search()
	{
		$this->load->helper('tyzen');
		$segments = tags_from_ci_uri($this->uri->segment_array());
		// last item is not a tag
		$searched_tags = array();
		$searched_str = '';
		for($i=0;$i<count($segments);$i++)
		{
			if($i<count($segments)-1) $searched_tags[] = $segments[$i];
			else $searched_str = $segments[$i];
		}
		
		if( $searched_str != '' )
		{
			$this->load->database();
			$this->load->config('tyzen');
			
			$results = array();
			
			foreach($this->config->item('ty_db_fields_search_contacts') as $field)
			{
				$this->db->select( $field );
				$this->db->from( $this->config->item('contacts','ty_db_tables'));
				foreach( $searched_tags as $key => $tag )
				{
					$this->db->from( $this->config->item('contact_tags','ty_db_tables') . ' AS t' . $key );
					$this->db->where( 't'.$key.'.tag', $tag );
					$this->db->where( 'contacts_id = t'.$key.'.contact_id' );
				}
				$this->db->group_by('contacts_id');
				$this->db->like( $field, $searched_str );
				$query = $this->db->get();
				if ( $query->num_rows() )
					foreach ( $query->result_array() as $row )
						if(!in_array($row[$field], $results))
							$results[] = $row[$field];
			}
			
			sort($results);
			echo json_encode($results);
		}
	}
	
	function location_search( $str = '' )
	{
		if($str != '')
		{
			$this->load->database();
			$this->load->config('tyzen');
			
			$results = array();
			
			foreach($this->config->item('ty_db_fields_search_locations') as $field)
			{
				$this->db->select( $field );
				$this->db->from( $this->config->item('locations','ty_db_tables'));
				$this->db->like( $field, $str );
				$query = $this->db->get();
				if ( $query->num_rows() )
					foreach ( $query->result_array() as $row )
						if(!in_array($row[$field], $results))
							$results[] = $row[$field];
			}
			
			sort($results);
			echo json_encode($results);
		}
	}
	
	function city_search( $str = '' )
	{
		if($str != '')
		{
			$this->load->database();
			$this->load->config('tyzen');
			
			$results = array();
			
			foreach($this->config->item('ty_db_fields_search_cities') as $field)
			{
				$this->db->select( $field );
				$this->db->from( $this->config->item('cities','ty_db_tables'));
				$this->db->like( $field, $str );
				$query = $this->db->get();
				if ( $query->num_rows() )
					foreach ( $query->result_array() as $row )
						if(!in_array($row[$field], $results))
							$results[] = $row[$field];
			}
			
			sort($results);
			echo json_encode($results);
		}
	}
	
	function tag_search( $str = '' )
	{
		if($str != '')
		{
			$this->load->database();
			$this->load->config('tyzen');
			
			$results = array();
			$this->db->select( 'tag' );
			$this->db->from( $this->config->item('contact_tags','ty_db_tables'));
			$this->db->like( 'tag', $str );
			$this->db->group_by( 'tag', $str );
			$query = $this->db->get();
			if ( $query->num_rows() )
				foreach ( $query->result_array() as $row )
						$results[] = $row['tag'];
			
			sort($results);
			echo json_encode($results);
		}
	}
	
	function contacts_by_tags()
	{
		$this->load->database();
		$this->load->config('tyzen');
		$this->load->helper('url');
		$this->load->helper('tyzen');
		$this->load->model('tyzen_model');
		
		$searched_tags = tags_from_ci_uri($this->uri->segment_array());
		$data = $this->tyzen_model->get_contacts( array('tags'=>$searched_tags), true );
		$this->load->view('tyzen/ajax/contacts_by_tags', $data);
	}
	
	function tagging( $contact_id = false, $tag = false, $action = false )
	{
		if(!$contact_id) die('no contact_id');
		if(!$tag) die('no tag');
		if(!$action) die('no action');
		$tag = urldecode($tag);
		$this->load->helper('url');
		$this->load->helper('tyzen');
		$this->load->database();
		$this->load->config('tyzen');
		$this->load->model('tyzen_model');
		$tagged = '';
		if($action=='tag')
		{
			$this->tyzen_model->tag( $contact_id, $tag );
			$tagged = true;
		}
		elseif($action=='untag')
		{
			$this->tyzen_model->untag( $contact_id, $tag );
			$tagged = false;
		}
		$tagging_data = array('contact_id'=>$contact_id, 'tag'=>$tag, 'tagged'=>$tagged);
		$this->load->view('tyzen/ajax/tagging', $tagging_data );
	}
}
