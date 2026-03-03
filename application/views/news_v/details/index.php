<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view("includes/head"); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
</head>
<body>
<div class="page-wrapper">
    <div class="preloader">
        <div class="vertical-centered-box">
            <div class="content">
                <div class="loader-circle"></div>
                <div class="loader-line-mask">
                    <div class="loader-line"></div>
                </div>
                <img src="<?= base_url(""); ?>/assets/images/preloader.png" alt="">
            </div>
        </div>
    </div>
    <header id="header">
        <?php $this->load->view("includes/header"); ?>
    </header>
    <?php $this->load->view("news_v/details/content"); ?>
    <footer class="wpo-site-footer">
        <?php $this->load->view("includes/footer"); ?>
    </footer>
</div>
<?php $this->load->view("includes/include_script"); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
<script>
    $(".popup-link").magnificPopup({
        type: "image",
        gallery: { enabled: true }
    });
</script>
</body>
</html>