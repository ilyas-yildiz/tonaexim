<!DOCTYPE html>
<html lang="tr">
<head>
    <?php $this->load->view("includes/head"); ?>
    <link rel="stylesheet" href="<?= base_url("assets/css/dropify.min.css"); ?>">
</head>
<body>
<div class="preloader"><span class="preloader-gif"></span></div>
<div class="top-bar">
    <?php $this->load->view("includes/topbar"); ?>
</div>
<?php $this->load->view("includes/header"); ?>
<?php $this->load->view("$viewFolder/$subViewFolder/content"); ?>
<footer class="footer-area">
    <?php $this->load->view("includes/footer"); ?>
</footer>
<?php $this->load->view("includes/include_script"); ?>
<script src="<?= base_url("assets/js/dropify.min.js"); ?>"></script>
<script>
    $('.dropify').dropify({
        messages: {
            default: 'Fotoğraf yüklemek için sürükleyiniz.',
            replace: 'Fotoğraf değiştirmek için sürükleyiniz.',
            remove: 'SİL',
            error: 'Hata'
        }
    });
</script>
</body>
</html>