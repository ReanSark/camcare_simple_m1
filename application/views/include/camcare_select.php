<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>
<!-- Include AFTER the page's final jQuery script. Do not load jQuery here. -->
<link rel="stylesheet" href="<?php echo base_url(); ?>public/css/select2.min.css">
<style>
    .select2-container--default .select2-results > .select2-results__options {
        max-height: 400px;
    }
</style>
<script src="<?php echo base_url(); ?>public/js/select2.min.js"></script>
<script src="<?php echo base_url(); ?>public/js/camcare-select.js"></script>