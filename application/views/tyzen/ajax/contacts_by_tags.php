<?php if(empty($contacts)) { ?>no data<?php } else { ?>
<div>
<?php foreach($contacts as $contact) { ?>
	<div><?=display_my_contact( $contact );?></div>
<?php } ?>
</div>
<?php } ?>
