<span class="nav"><?php echo anchor('tyzen/contacts', $this->lang->line('ty_contacts'));?></span>
<span class="nav"><?php echo anchor('tyzen/locations', $this->lang->line('ty_locations'));?></span>
<span class="nav"><?php echo anchor('tyzen/cities', $this->lang->line('ty_cities'));?></span>
<span class="nav"><?php echo anchor('tyzen/tags', $this->lang->line('ty_tags'));?></span>
<h1>Data import with csv</h1>
<h2>Instructions</h2>
<p>This page only transforms a csv text into another (maybe invalid) one.
If everything goes well, the new csv text is a valid set of SQL queries.</p>
<!--
valid sqlite queries
SELECT email,email_details FROM tyzen_contacts,tyzen_emails WHERE tyzen_contacts.contacts_id=tyzen_emails.contact_id AND tyzen_contacts.contacts_id=1;
Christophe,Gragnic,tyzen_emails,email,the_email,email_details,the_details
INSERT INTO tyzen_emails (contact_id, email, email_details) VALUES (1, 'the_email', 'the_details');
DELETE FROM tyzen_emails WHERE contact_id=1 AND email='the_email';
-->
<p>The first line indicates your search fields (they should be names of fields of the 'tyzen_contacts' table).</p>
<p>The remaining lines contain the data to feed the search fields and the data to insert in the database.</p>
<p>There should be no unwanted space around your commas.</p>
<h2>Example</h2>
<pre>
firstname,lastname
Christophe,Gragnic,tablename,field1,value1,field2,value2…
</pre>
<h2>The form</h2>
<?=form_open( $target_url )?>
<fieldset>
<legend>csv import data</legend>
<textarea name="csv" rows="12" cols="80"><?=@$csv?></textarea>
</fieldset>


<form enctype="multipart/form-data" action="__URL__" method="POST">
    <!-- MAX_FILE_SIZE must precede the file input field -->
    <input type="hidden" name="MAX_FILE_SIZE" value="30000" />
    <!-- Name of input element determines name in $_FILES array -->
    Send this file: <input name="userfile" type="file" />
    <input type="submit" value="Send File" />
</form>


<?=form_submit( 'submit', 'ok' )?>
<?=form_close()?>
