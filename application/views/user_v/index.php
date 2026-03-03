<!DOCTYPE html>
<html lang="tr">
<head>
    <?php $this->load->view("includes/head"); ?>
</head>
<body>
<div class="preloader"><span class="preloader-gif"></span></div>
<div class="top-bar">
    <?php $this->load->view("includes/topbar"); ?>
</div>
<?php $this->load->view("includes/header"); ?>
<?php $this->load->view("$viewFolder/content"); ?>
<footer class="footer-area">
    <?php $this->load->view("includes/footer"); ?>
</footer>
<?php $this->load->view("includes/include_script"); ?>
</body>
</html>