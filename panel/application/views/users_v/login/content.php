<div class="simple-page-wrap">
    <div class="simple-page-logo animated swing">
        <a href="<?= base_url("../"); ?>">
            <span><i class="fa fa-gg"></i></span>
            <span>ENDERUN CMS</span>
        </a>
    </div><!-- logo -->
    <div class="simple-page-form animated flipInY" id="login-form">
        <h4 class="form-title m-b-xl text-center">Bilgilerinizle ENDERUN CMS'e giriş yapın</h4>
        <form action="<?php echo base_url("userop/do_login"); ?>" method="post">
            <div class="form-group">
                <input id="sign-in-email" type="email" class="form-control" placeholder="E-posta" name="user_email">
                <?php if(isset($form_error)){ ?>
                    <small class="pull-right input-form-error"> <?php echo form_error("user_email"); ?></small>
                <?php } ?>
            </div>
            <input type="hidden" name="deneme" value="test">
            <div class="form-group">
                <input id="sign-in-password" type="password" class="form-control" placeholder="Şifre" name="user_password">
                <?php if(isset($form_error)){ ?>
                    <small class="pull-right input-form-error"> <?php echo form_error("user_password"); ?></small>
                <?php } ?>
            </div>
            <div class="g-recaptcha g-rec-login" style="margin-left: 5%" data-sitekey="<?php echo $this->config->item('google_key') ?>"></div>
            <button type="submit" class="btn btn-primary" style="margin-top: 20px">Giriş Yap</button>
        </form>
    </div><!-- #login-form -->

    <div class="simple-page-footer">
        <p><a href="<?php echo base_url("sifremi-unuttum"); ?>">Şifremi Unuttum ?</a></p>
    </div><!-- .simple-page-footer -->

<!--    <div class="simple-page-footer">-->
<!--        <p><a href="javascript:void(0);" onclick="fbLogin()">Facebook ile Giriş Yap</a></p>-->
<!--    </div>-->

</div><!-- .simple-page-wrap -->