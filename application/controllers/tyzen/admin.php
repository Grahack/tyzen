<?php

class Admin extends Controller {

	function Admin()
	{
		parent::Controller();
		$this->load->helper('url');
		$this->load->helper('tyzen');
		$this->load->config('tyzen');
		$this->lang->load('country');
		$this->lang->load('tyzen');
	}
	
	function index()
	{
		$this->load->view('tyzen/header');
		$this->load->view('tyzen/admin/home');
		$this->load->view('tyzen/footer');
	}
	
	function install_db()
	{
		$this->load->view('tyzen/header');
		$this->load->database();
		$this->load->dbforge();
		$ok = true;
		$array_for_ids = array('type' => 'INT', 'constraint' => 9, 'unsigned' => TRUE);
		$builtin_fields = array(
			'contacts' => array(
				'fields' => array(
					'date_of_birth' => array(
						'type' => 'DATE',
						),
					'gender' => array(
						'type' => 'SET',
						'constraint' => "'male','female','none'",
						'default' => 'none',
						),
					),
				'keys' => array(),
				),
			'contact_auth_id' => array(
				'fields' => array(
					'contact_id' => $array_for_ids,
					'auth_id' => $array_for_ids,
					),
				'keys' => array('contact_id', 'auth_id'),
				),
			'locations' => array(
				'fields' => array(
					'address' => array(
						'type' => 'VARCHAR',
						'constraint' => $this->config->item('address','ty_field_size'),
						),
					'city_id' => $array_for_ids,
					),
				'keys' => array('city_id'),
				),
			'cities' => array(
				'fields' => array(
					'name' => array(
						'type' => 'VARCHAR',
						'constraint' => $this->config->item('cities','ty_field_size'),
						),
					'country_id' => array(
						'type' => 'VARCHAR',
						'constraint' => 2,
						),
					),
				'keys' => array(),
				),
			'contact_location' => array(
				'fields' => array(
					'contact_id' => $array_for_ids,
					'location_id' => $array_for_ids,
					'location_details' => array(
						'type' => 'VARCHAR',
						'constraint' => $this->config->item('contact_location_details','ty_field_size'),
						),
					),
				'keys' => array('contact_id', 'location_id'),
				),
			'phones_for_contacts' => array(
				'fields' => array(
					'contact_id' => $array_for_ids,
					'phones_for_contacts' => array(
						'type' => 'VARCHAR',
						'constraint' => $this->config->item('phone','ty_field_size'),
						),
					'phones_for_contacts_details' => array(
						'type' => 'VARCHAR',
						'constraint' => $this->config->item('phone_details','ty_field_size'),
						),
					),
				'keys' => array('contact_id'),
				),
			'phones_for_locations' => array(
				'fields' => array(
					'location_id' => $array_for_ids,
					'phones_for_locations' => array(
						'type' => 'VARCHAR',
						'constraint' => $this->config->item('phone','ty_field_size'),
						),
					'phones_for_locations_details' => array(
						'type' => 'VARCHAR',
						'constraint' => $this->config->item('phone_details','ty_field_size'),
						),
					),
				'keys' => array('location_id'),
				),
			'emails' => array(
				'fields' => array(
					'contact_id' => $array_for_ids,
					'email' => array(
						'type' => 'VARCHAR',
						'constraint' => $this->config->item('email','ty_field_size'),
						),
					'email_details' => array(
						'type' => 'VARCHAR',
						'constraint' => $this->config->item('email_details','ty_field_size'),
						),
					),
				'keys' => array('contact_id'),
				),
			'contact_relations' => array(
				'fields' => array(
					'contact_id_1' => $array_for_ids,
					'contact_id_2' => $array_for_ids,
					'type' => array(
						'type' => 'VARCHAR',
						'constraint' => $this->config->item('relation','ty_field_size'),
						),
					),
				'keys' => array('contact_id_1', 'contact_id_2'),
				),
			'contact_tags' => array(
				'fields' => array(
					'contact_id' => $array_for_ids,
					'tag' => array(
						'type' => 'VARCHAR',
						'constraint' => $this->config->item('tag','ty_field_size'),
						),
					),
				'keys' => array('contact_id'),
				),
			);
		$db_tables = $this->config->item('ty_db_tables');
		foreach(array_keys($db_tables) as $table)
		{
			// primary key
			$this->dbforge->add_field( array( $table.'_id' => array('type' => 'INT', 'constraint' => 9, 'unsigned' => TRUE, 'auto_increment' => TRUE )));
			$this->dbforge->add_key($table.'_id', TRUE);
			
			// prepare user fields
			$user_fields = array();
			$config_for_table = $this->config->item('ty_db_fields_'.$table);
			if(!empty($config_for_table))
			{
				foreach($config_for_table as $field => $length)
				{
					$user_fields[$field] = array(
						'type' => 'VARCHAR',
						'constraint' => $length
						);
				}
			}
			
			// merge with builtin ones
			$fields = array_merge($builtin_fields[$table]['fields'], $user_fields);
			$this->dbforge->add_field($fields);
			
			// external keys
			if(array_key_exists('keys',$builtin_fields[$table]) AND !empty($builtin_fields[$table]['keys']))
			{
				foreach($builtin_fields[$table]['keys'] as $key)
				{
					$this->dbforge->add_key($key);	
				}
			}
			if(!$this->dbforge->create_table($db_tables[$table], TRUE)) $ok = FALSE;
		}
		
		if( $ok)
		{
			echo 'everything is ok';
		}
		else
		{
			echo 'there was a problem';
		}
		
		$this->load->view('tyzen/footer');
	}
	
	function import_data()
	{
		$this->load->helper('form');
		$this->load->library('validation');
		$this->load->config('tyzen');
		$this->load->database();
		$rules[ 'csv' ] = 'required|xss_clean';
		$this->validation->set_rules( $rules );
		
		$bad_lines = array();
		
		$csv = $this->input->post( 'csv' );
		if ( $this->validation->run())
		{
			if (count($__FILES__)) {
				print_r($__FILES__['userfile']);
				exit();
			}
			$lines = explode( "\n", $csv );
			$new_csv = '';
			// ignore empty or commented lines,
			// report malformed and duplicate lines,
			// store other lines
			$first_line = true;
			$search_fields = array();
			foreach ( $lines as $line )
			{
				// the first line gives the fields to search
				if( $first_line )
				{
					$search_fields = explode( ',', $line );
					$first_line = false;
					$new_csv.= $line . "\n";
				}
				else
				{
					$id = '';
					$line = trim( $line );
					$first_char = substr( $line, 0, 1 );
					if ( $line != '' AND $first_char != '#' AND $first_char != ';' )
					{
						$values = explode( ',', $line );
						
						// ignore successful lines (beginning with 'INSERT')
						if( ! preg_match('/^INSERT/', $line))
						{
							// here is where we have work
							$this->db->select( 'contacts_id' );
							$this->db->from( $this->config->item('contacts','ty_db_tables'));
							foreach($search_fields as $key => $field)
								$this->db->where( $field, $values[$key] );
							
							$query = $this->db->get();
							// die($this->db->last_query());
							if ( $query->num_rows() == 1 )
							{
								foreach ( $query->result_array() as $row )
									$id = $row[ 'contacts_id' ];
								
							}
						}
					}
					// Replace line with SQL query if contact found.
					if ( $id )
					{
						// Christophe,Gragnic,tyzen_emails,email,the_email,email_details,the_details
						// INSERT INTO tyzen_emails (contact_id, email, email_details) VALUES (1, 'the_email', 'the_details');
						$non_search_fields = array();
						for ( $i = count( $search_fields ); $i < count( $values ); $i++ )
							$non_search_fields[] = $values[$i];
						$table = $non_search_fields[0];

						// non_search_fields must be odd
						if ( ! count( $non_search_fields ) % 2 ) {
							$new_csv.= $line . "\n";
							continue;
						}
						$columns_number = (count( $non_search_fields ) - 1) / 2;

						$columns = array("contact_id");
						for ( $i = 0; $i < $columns_number; $i++ )
							$columns[] = $non_search_fields[$i * 2 + 1];

						$values = array($id);
						for ( $i = 0; $i < $columns_number; $i++ )
							$values[] = $non_search_fields[$i * 2 + 2];
						$new_csv.= 'INSERT INTO ' . $table . ' (' . join(", ", $columns) . ") VALUES ('" . join("', '", $values) . "');" . "\n";

					}
					else
					{
						$new_csv.= $line . "\n";	
					}
				}
			}
			$csv = $new_csv;
		}
		
		$data[ 'target_url' ] = $this->uri->uri_string();
		$data[ 'csv' ] = $csv;
		
		$this->load->view( 'tyzen/header');
		$this->load->view( 'tyzen/admin/import_data', $data );
		$this->load->view( 'tyzen/footer');
	}
	
	function backup_db()
	{
		$this->load->dbutil();
		$filename = date( 'Ymd' ) . '_contacts';
		$prefs = array(
				'tables'     => $this->config->item( 'ty_db_tables' ),
				'ignore'     => array(),
				'format'     => 'zip',              // gzip, zip, txt
				'filename'   => $filename . '.sql', // file in the zip
				'add_drop'   => TRUE,
				'add_insert' => TRUE,
				'newline'    => "\n"
			);
		
		$this->load->helper('download');
		$backup =& $this->dbutil->backup( $prefs );
		force_download( $filename . '.zip', $backup );
	}
	
	function vcf()
	{
		$this->load->database();
		$this->load->model('tyzen_model');
		$this->load->helper('tyzen');
		
		$contacts = $this->tyzen_model->get_contacts();
		$locations = $this->tyzen_model->get_locations();
		
		$vcf = '';
		foreach($contacts['contacts'] as $contact)
		{
			$vcf_content = $this->load->view(
				'tyzen/contacts/view_vcf',
				array('contact' => $contact,
					'locations' => $contacts['locations'],
					'cities' => $contacts['cities']),
				true);
			$vcf.= norm( $vcf_content );
		}
		foreach($locations['locations'] as $location)
		{
			$vcf_content = $this->load->view(
				'tyzen/locations/view_vcf',
				array('contacts' => $contacts,
					'location' => $location,
					'locations' => $locations['locations'],
					'cities' => $locations['cities']),
				true);
			$vcf.= norm( $vcf_content );
		}
		
		echo $vcf;
	}

	function vcfs()
	{
		$this->load->database();
		$this->load->model('tyzen_model');
		$this->load->helper('tyzen');
		
		$this->load->library('zip');
		$contacts = $this->tyzen_model->get_contacts();
		
		$files = array();
		$ext = '.vcf';
		foreach($contacts['contacts'] as $contact)
		{
			$vcf_name = norm( $contact['lastname'].'_'.$contact['firstname']);
			$non_repeating_key = 0;
			while ( array_key_exists( $vcf_name . $ext, $files ))
			{
				$non_repeating_key++;
				$vcf_name = $vcf_name . '_' . $non_repeating_key;
			}
			$vcf_content = $this->load->view(
				'tyzen/contacts/view_vcf',
				array('contact' => $contact,
					'locations' => $contacts['locations'],
					'cities' => $contacts['cities']),
				true);
			$files[ $vcf_name . $ext ] = norm( $vcf_content );
		}
		
		$this->zip->add_data( $files );
		$this->zip->download( date( 'Ymd' ) . '_contacts_vcfs.zip' );
	}
	
	function annivs()
	{
		$this->load->database();
		$this->load->model('tyzen_model');
		$this->load->helper('tyzen');
		
		$this->load->library('zip');
		$contacts = $this->tyzen_model->get_contacts();
		
		$files = array();
		$ext = '.txt';

		$today_mmdd = date('md');
		$today_year = date('Y');
		foreach($contacts['contacts'] as $contact)
		{
			$dob = $contact['date_of_birth'];
			if ($dob == '' || $dob == '0000-00-00') continue;
			$dob_mmdd = substr($dob, 5, 2) . substr($dob, 8, 2);
			$dob_year = substr($dob, 0, 4);
			$age = $today_year - $dob_year;
			$anniv_year = $today_year;
			if (strcmp($today_mmdd, $dob_mmdd) > 0) {
				$age++;
				$anniv_year++;
			}
			$txt_name = norm($anniv_year.$dob_mmdd.' '.$contact['lastname'].' '.$contact['firstname']);
			$files[ $txt_name . $ext ] = $age.' ans ('.$dob.')';
		}
		
		$this->zip->add_data( $files );
		$this->zip->download( date( 'Ymd' ) . '_contacts_annivs.zip' );
	}
	
	function txts()
	{
		$this->load->database();
		$this->load->model('tyzen_model');
		$this->load->helper('tyzen');
		
		$this->load->library('zip');
		
		$this->lang->load('calendar');
		
		$contacts = $this->tyzen_model->get_contacts();
		
		$files = array();
		$ext = '.txt';
		foreach($contacts['contacts'] as $contact)
		{
			$txt_name = norm( $contact['lastname'].'_'.$contact['firstname']);
			$non_repeating_key = 0;
			while ( array_key_exists( strtolower($txt_name[0]) . '/' . $txt_name . $ext,
				$files ))
			{
				$non_repeating_key++;
				$txt_name = $txt_name . '_' . $non_repeating_key;
			}
			$txt_content = $this->load->view(
				'tyzen/contacts/view_txt',
				array('contact' => $contact,
					'locations' => $contacts['locations'],
					'cities' => $contacts['cities']),
				true);
			$files[ strtolower($txt_name[0]) . '/' . $txt_name . $ext ] =
				norm( $txt_content );
		}
		
		$files['birthdays' . $ext] = $this->load->view(
			'tyzen/contacts/birthdays_txt',
			array('soon_birthdays' => $this->tyzen_model->get_soon_birthdays()),
			true);
		
		$this->zip->add_data( $files );
		$this->zip->download( date( 'Ymd' ) . '_contacts_txts.zip' );
	}
}
