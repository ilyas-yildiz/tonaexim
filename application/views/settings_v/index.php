<!DOCTYPE html>
<html lang="en">

<head>
    <?php $this->load->view('includes/head'); ?>
    <?php $this->load->view('includes/include_style'); ?>
</head>
<body>
<div class="body-inner">
    <?php $this->load->view('includes/topbar'); ?>
    <?php $this->load->view('includes/header'); ?>
    <?php $this->load->view('settings_v/content'); ?>
    <?php $this->load->view('includes/footer'); ?>
</div>
<a id="scrollTop">
    <i class="icon-chevron-up1"></i>
    <i class="icon-chevron-up1"></i>
</a>
<?php $this->load->view('includes/include_script'); ?>
</body>
</html>