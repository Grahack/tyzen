<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="fr" lang="fr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Tyzen</title>
		<style type='text/css' media='all'>@import url('<?=$this->config->item('base_url')?>public/reset.css');</style>
		<link rel='stylesheet' type='text/css' media='all' href='<?=$this->config->item('base_url')?>public/reset.css' />
		<style type='text/css' media='all'>@import url('<?=$this->config->item('base_url')?>public/style.css');</style>
		<link rel='stylesheet' type='text/css' media='all' href='<?=$this->config->item('base_url')?>public/style.css' />
		
		<?php if(!empty($css_array)) foreach($css_array as $css) { ?>
		<style type='text/css' media='all'>@import url('<?=$this->config->item('base_url')?>public/<?=$css?>.css');</style>
		<link rel='stylesheet' type='text/css' media='all' href='<?=$this->config->item('base_url')?>public/<?=$css?>.css' />
		<?php } ?>
		
		<?php if(!empty($js_array)) foreach($js_array as $js) { ?>
		<script type="text/javascript" src="<?=$this->config->item('base_url')?>public/<?=$js?>.js"></script>
		<?php } ?>

		<?php if(!empty($autocomplete_array)) foreach($autocomplete_array as $ac) { ?>
		<script type="text/javascript">
		$(function(){
			setAutoComplete("<?=$ac[0]?>", "<?=$ac[1]?>", "<?php echo site_url($ac[2])?>/");
		});
		</script>
		<?php } ?>
	</head>
	<body>
		<div class="header-links"><?php echo anchor_popup( 'tyzen/tags/table', $this->lang->line( 'ty_tags_table' )); ?></div>
		<div class="header-links"><?php echo anchor_popup( 'tyzen/admin/txts', $this->lang->line( 'ty_txts' )); ?></div>
		<div class="header-links"><?php echo anchor_popup( 'tyzen/admin/vcfs', $this->lang->line( 'ty_vcfs' )); ?></div>
		<div class="header-links"><?php echo anchor_popup( 'tyzen/admin/vcf', $this->lang->line( 'ty_global_vcf' )); ?></div>
		<div class="header-links"><?php echo anchor_popup( 'tyzen/admin/backup_db', $this->lang->line( 'ty_backup' )); ?></div>
		<div class="header-links"><?php echo help_link(); ?></div>
		<div class="header-links"><?php echo anchor( 'tyzen/contacts/edit', $this->lang->line( 'ty_quick_contact' )); ?></div>
