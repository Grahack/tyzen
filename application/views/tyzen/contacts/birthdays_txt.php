<?=$this->lang->line('ty_birthdays')?>
<?php if(!empty($soon_birthdays)) { ?>
<?php foreach($soon_birthdays as $date => $contacts) { ?>
<?php echo "\n" . pretty_date($date) . "\n";?>
<?php foreach($contacts as $contact) { ?>
  <?=display_my_contact( $contact ) . ' (' . how_old($contact, TRUE) . ' ' . $this->lang->line('ty_years') . ")\n";?>
<?php } ?>
<?php } ?>
<?php } else { ?>
<?="\n\n" . $this->lang->line('ty_none')?>
<?php } ?>
