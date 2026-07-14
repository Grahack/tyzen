<?php
class Tyzen_model extends Model {

	function Tyzen_model()
	{
		parent::Model();
	}
	
	function get_contacts( $search = array(), $contacts_only = false )
	{
		if(empty($search)) $search['str'] = '';
		
		// list the contacts
		$contacts = array();
		$this->db->select( 'contacts_id' );
		$this->db->select( 'date_of_birth' );
		$this->db->select( 'gender' );
		// get the custom fields
		foreach(array_keys($this->config->item('ty_db_fields_contacts')) as $field)
			$this->db->select( $field );
		$this->db->from( $this->config->item('contacts','ty_db_tables'));
		// filter according to the search
		foreach( $search as $type => $param )
		{
			switch( $type )
			{
				case 'id':
					$this->db->where( 'contacts_id', $param );
					break;
				case 'str':
					if($param!='')
					{
						foreach($this->config->item('ty_db_fields_search_contacts') as $field)
							$this->db->or_where( $field, $param );
					}
					break;
				case 'tags':
					if(!empty($param))
					{
						if(!is_array($param)) $param = array($param);
						foreach( $param as $key => $tag )
						{
							$this->db->from( $this->config->item('contact_tags','ty_db_tables') . ' AS t' . $key );
							$this->db->where( 't'.$key.'.tag', $tag );
							$this->db->where( 'contacts_id = t'.$key.'.contact_id' );
						}
						$this->db->group_by('contacts_id');
					}
					break;
				default: ;
			}
		}
		$query = $this->db->get();
		//die($this->db->last_query());
		if ( $query->num_rows() )
		{
			foreach ( $query->result_array() as $row )
				$contacts[] = $row;
		}
		
		usort($contacts, 'sort_my_contacts');
		
		if( $contacts_only ) return array( 'contacts' => $contacts );
		
		// give them locations
		$needed_locations = array();
		foreach($contacts as $key => $contact)
		{
			$locations = array();
			$this->db->select( 'location_id' );
			// get the custom fields
			foreach(array_keys($this->config->item('ty_db_fields_locations')) as $field)
				$this->db->select( $field );
			$this->db->from( $this->config->item('contact_location','ty_db_tables'));
			$this->db->where( 'contact_id', $contact['contacts_id'] );
			$query = $this->db->get();
			if ( $query->num_rows() )
			{
				foreach ( $query->result_array() as $row )
				{
					$locations[$row['location_id']] = $row['location_details'];
					if(!in_array($row['location_id'], $needed_locations))
						$needed_locations[] = $row['location_id'];
				}
			}
			$contacts[$key]['locations'] = $locations;
		}
		
		// give them phones
		foreach($contacts as $key => $contact)
		{
			$phones = array();
			$this->db->select( 'phones_for_contacts' );
			$this->db->select( 'phones_for_contacts_details' );
			$this->db->from( $this->config->item('phones_for_contacts','ty_db_tables'));
			$this->db->where( 'contact_id', $contact['contacts_id'] );
			$query = $this->db->get();
			if ( $query->num_rows() )
			{
				foreach ( $query->result_array() as $row )
					$phones[$row['phones_for_contacts']] = $row['phones_for_contacts_details'];
			}
			$contacts[$key]['phones'] = $phones;
		}
		
		// give them emails
		foreach($contacts as $key => $contact)
		{
			$emails = array();
			$this->db->select( 'email' );
			$this->db->select( 'email_details' );
			$this->db->from( $this->config->item('emails','ty_db_tables'));
			$this->db->where( 'contact_id', $contact['contacts_id'] );
			$query = $this->db->get();
			if ( $query->num_rows() )
			{
				foreach ( $query->result_array() as $row )
					$emails[$row['email']] = $row['email_details'];
			}
			$contacts[$key]['emails'] = $emails;
		}
		
		// give them tags
		foreach($contacts as $key => $contact)
		{
			$tags = array();
			$this->db->select( 'tag' );
			$this->db->from( $this->config->item('contact_tags','ty_db_tables'));
			$this->db->where( 'contact_id', $contact['contacts_id'] );
			$query = $this->db->get();
			if ( $query->num_rows() )
			{
				foreach ( $query->result_array() as $row )
					$tags[] = $row['tag'];
			}
			sort($tags);
			$contacts[$key]['tags'] = $tags;
		}
		
		// fetch needed locations
		$locations = array();
		$needed_cities = array();
		$this->db->select( 'locations_id' );
		$this->db->select( 'address' );
		$this->db->select( 'city_id' );
		// get the custom fields
		foreach(array_keys($this->config->item('ty_db_fields_locations')) as $field)
			$this->db->select( $field );
		$this->db->from( $this->config->item('locations','ty_db_tables'));
		// build the giant OR
		foreach($needed_locations as $location_id)
			$this->db->or_where( 'locations_id', $location_id );
		$query = $this->db->get();
		if ( $query->num_rows() )
		{
			foreach ( $query->result_array() as $row )
			{
				$locations[$row['locations_id']] = $row;
				if(!in_array($row['city_id'], $needed_cities))
					$needed_cities[] = $row['city_id'];
			}
		}
		
		// give them phones
		foreach($locations as $key => $location)
		{
			$phones = array();
			$this->db->select( 'phones_for_locations' );
			$this->db->select( 'phones_for_locations_details' );
			$this->db->from( $this->config->item('phones_for_locations','ty_db_tables'));
			$this->db->where( 'location_id', $location['locations_id'] );
			$query = $this->db->get();
			if ( $query->num_rows() )
			{
				foreach ( $query->result_array() as $row )
					$phones[$row['phones_for_locations']] = $row['phones_for_locations_details'];
			}
			$locations[$key]['phones'] = $phones;
		}
		
		// fetch needed cities
		$cities = array();
		$this->db->select( 'cities_id' );
		$this->db->select( 'name' );
		$this->db->select( 'country_id' );
		// get the custom fields
		foreach(array_keys($this->config->item('ty_db_fields_cities')) as $field)
			$this->db->select( $field );
		$this->db->from( $this->config->item('cities','ty_db_tables'));
		// build the giant OR
		foreach($needed_cities as $city_id)
			$this->db->or_where( 'cities_id', $city_id );
		$query = $this->db->get();
		if ( $query->num_rows() )
		{
			foreach ( $query->result_array() as $row )
				$cities[$row['cities_id']] = $row;
		}
		
		return array(
			'contacts' => $contacts,
			'locations' => $locations,
			'cities' => $cities
			);
	}
	
	function get_locations( $search = '', $locations_only = false )
	{
		// list the locations
		$locations = array();
		$needed_cities = array();
		$this->db->select( 'locations_id' );
		$this->db->select( 'address' );
		$this->db->select( 'city_id' );
		// get the custom fields
		foreach(array_keys($this->config->item('ty_db_fields_locations')) as $field)
			$this->db->select( $field );
		// filter according to the search
		if( $search )
		{
			if( preg_match('/[0-9]+/', $search) AND strpos( $search, ' ' ) === false )
			{
				$this->db->where( 'locations_id', $search );
			}
			else
			{
				foreach($this->config->item('ty_db_fields_search_locations') as $field)
					$this->db->or_where( $field, $search );
			}
		}
		$this->db->from( $this->config->item('locations','ty_db_tables'));
		$query = $this->db->get();
		if ( $query->num_rows() )
		{
			foreach ( $query->result_array() as $row )
			{
				$locations[] = $row;
				if(!in_array($row['city_id'], $needed_cities))
					$needed_cities[] = $row['city_id'];
			}
		}
		
		// give them phones
		foreach($locations as $key => $location)
		{
			$phones = array();
			$this->db->select( 'phones_for_locations' );
			$this->db->select( 'phones_for_locations_details' );
			$this->db->from( $this->config->item('phones_for_locations','ty_db_tables'));
			$this->db->where( 'location_id', $location['locations_id'] );
			$query = $this->db->get();
			if ( $query->num_rows() )
			{
				foreach ( $query->result_array() as $row )
					$phones[$row['phones_for_locations']] = $row['phones_for_locations_details'];
			}
			$locations[$key]['phones'] = $phones;
		}
		
		if( $locations_only ) return array( 'locations' => $locations );
		
		// fetch needed cities
		$cities = array();
		$this->db->select( 'cities_id' );
		$this->db->select( 'name' );
		$this->db->select( 'country_id' );
		// get the custom fields
		foreach(array_keys($this->config->item('ty_db_fields_cities')) as $field)
			$this->db->select( $field );
		$this->db->from( $this->config->item('cities','ty_db_tables'));
		// build the giant OR
		foreach($needed_cities as $city_id)
			$this->db->or_where( 'cities_id', $city_id );
		$query = $this->db->get();
		if ( $query->num_rows() )
		{
			foreach ( $query->result_array() as $row )
				$cities[$row['cities_id']] = $row;
		}
		
		// TODO: usort($locations, 'sort_my_locations'); en fction des villes
		
		return array(
			'locations' => $locations,
			'cities' => $cities
			);
	}
	
	function get_cities( $search = '' )
	{
		// prevents 'no city' to return everything
		if( $search === 0 ) return array( 'cities' => array( array() ));
		
		// list the cities
		$cities = array();
		$this->db->select( 'cities_id' );
		$this->db->select( 'name' );
		$this->db->select( 'country_id' );
		// get the custom fields
		foreach(array_keys($this->config->item('ty_db_fields_cities')) as $field)
			$this->db->select( $field );
		// filter according to the search
		if( $search )
		{
			if( preg_match('/[0-9]+/', $search) AND strpos( $search, ' ' ) === false )
			{
				$this->db->where( 'cities_id', $search );
			}
			else
			{
				foreach($this->config->item('ty_db_fields_search_cities') as $field)
					$this->db->or_where( $field, $search );
			}
		}
		$this->db->from( $this->config->item('cities','ty_db_tables'));
		$query = $this->db->get();
		if ( $query->num_rows() )
		{
			foreach ( $query->result_array() as $row )
			{
				$cities[] = $row;
			}
		}
		return array( 'cities' => $cities );
	}
	
	function get_tags( $searched_tags = array() )
	{
		// toute la section 'tag cloud' est pompée sur
		// http://www.pckult.net/index.php?Itemid=7&id=551&option=com_content&task=view
		$tags = array();

		// Quick fix to support sqlite3: $tag_col_str is 't.tag' or 'tag'
		
		if(empty($searched_tags))
		{
			$tag_col_str = 'tag';

			$this->db->from( $this->config->item('contact_tags','ty_db_tables'));
			
			$this->db->select( $tag_col_str );
			$this->db->select( 'COUNT(contact_tags_id) as quantity' );
		}
		else
		{
			$tag_col_str = 't.tag';

			$this->db->from( $this->config->item('contact_tags','ty_db_tables') . ' AS t');
			
			foreach( $searched_tags as $key => $tag )
			{
				$this->db->from( $this->config->item('contact_tags','ty_db_tables') . ' AS t' . $key );
				$this->db->where( 't'.$key.'.tag', $tag );
				$this->db->where( 't.contact_id = t'.$key.'.contact_id' );
				$this->db->where( 't.tag != t'.$key.'.tag' );
			}
			
			$this->db->select( $tag_col_str );
			$this->db->select( 'COUNT(t.contact_tags_id) as quantity' );	
		}
		
		$this->db->group_by( $tag_col_str );
		$query = $this->db->get();
		if ( $query->num_rows() )
		{
			foreach ( $query->result_array() as $row )
			{
				$tags[$row['tag']] = $row['quantity'];
			}
		}
		return $tags;
	}
	
	function tag( $contact_id, $tag )
	{
		if(trim($tag)=='') return;
		$this->db->set( 'contact_id', $contact_id);
		$this->db->set( 'tag', $tag );
		$this->db->insert( $this->config->item( 'contact_tags','ty_db_tables' ));
	}
	
	function untag( $contact_id, $tag )
	{
		if(trim($tag)=='') return;
		$this->db->where( 'contact_id', $contact_id);
		$this->db->where( 'tag', $tag );
		$this->db->delete( $this->config->item( 'contact_tags','ty_db_tables' ));
	}
	
	function get_soon_birthdays()
	{
		// list the contacts with birth dates
		$birthdays = array();
		$this->db->select( 'contacts_id' );
		$this->db->select( 'date_of_birth' );
		// get the custom fields
		foreach(array_keys($this->config->item('ty_db_fields_contacts')) as $field)
			$this->db->select( $field );
		$this->db->from( $this->config->item('contacts','ty_db_tables'));
		$this->db->where( 'date_of_birth != 0000-00-00' );
		$query = $this->db->get();
		if ( $query->num_rows() )
		{
			foreach ( $query->result_array() as $row )
			{
				// key is mm-dd
				$date = substr($row['date_of_birth'],5,5);
				$birthdays[$date][] = $row;
			}
		}

		// build the array of birthdays that come soon
		ksort($birthdays);
		$next_year = array();
		$this_year = array();
		$limit = 1000;
		$count = 0;
		date_default_timezone_set('Europe/Paris');
		$today = date('m-d');
		foreach( $birthdays as $date => $contacts)
		{
			if(strcmp($today,$date)>0) $next_year[$date] = $contacts;
			else $this_year[$date] = $contacts;
			$count++;
			if($count==$limit) break;
		}
		
		return array_merge($this_year,$next_year);
	}
}
