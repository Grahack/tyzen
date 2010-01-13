<?=form_open( $target_url )?>
<fieldset>
<legend>csv import data</legend>
<textarea name="csv" rows="12" cols="80"><?=@$csv?></textarea>
</fieldset>
<?=form_submit( 'submit', 'ok' )?>
<?=form_close()?>
