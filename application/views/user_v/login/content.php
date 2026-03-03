<div class="main-content-area">

    <!-- =-=-=-=-=-=-= Page Breadcrumb =-=-=-=-=-=-= -->
    <section class="page-title nasil-kullanilir-pt">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-sm-7 co-xs-12 text-left">
                    <h1 class="title-nk"><?= $pageName; ?></h1>
                </div>
                <!-- end col -->
                <div class="col-md-6 col-sm-5 co-xs-12 text-right">
                    <div class="bread">
                        <ol class="breadcrumb">
                            <li><a href="<?= base_url(); ?>">Ana Sayfa</a>
                            </li>
                            <li class="active">Üye ol</li>
                        </ol>
                    </div>
                    <!-- end bread -->
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </section>

    <!-- =-=-=-=-=-=-= Page Breadcrumb End =-=-=-=-=-=-= -->

    <!-- =-=-=-=-=-=-= Login Form =-=-=-=-=-=-= -->
    <section class="section-padding-80 white" id="login">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-sm-offset-3 col-md-4 col-md-offset-4">

                    <div class="box-panel">

                        <!-- buttons top -->
<!--                        <a href="#" class="btn btn-default facebook"><i class="fa fa-facebook icons"></i> Facebook ile Kaydol</a>-->
<!--                        <a href="#" class="btn btn-default google"><i class="fa fa-google-plus icons"></i> Google ile Kaydol</a>-->
                        <!-- end buttons top -->

<!--                        <p class="text-center margin-top-10"><span class="span-line">veya</span>-->
<!--                        </p>-->

                        <!-- form login -->
                        <form action="<?php echo base_url("form-send"); ?>" method="post">
                            <div class="form-group">
                                <label>Email</label>
                                <input name="user_email" type="email" placeholder="E-posta Adresiniz" class="form-control">
                                <?php if(isset($form_error)){ ?>
                                    <small class="pull-right input-form-error"> <?php echo form_error("user_email"); ?></small>
                                <?php } ?>
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input name="user_password" type="password" placeholder="Şifrenizi Girin" class="form-control">
                                <?php if(isset($form_error)){ ?>
                                    <small class="pull-right input-form-error"> <?php echo form_error("user_password"); ?></small>
                                <?php } ?>
                            </div>
<!--                            <div class="form-group">-->
<!--                                <div class="row">-->
<!--                                    <div class="col-xs-6">-->
<!--                                        <div class="checkbox flat-checkbox">-->
<!--                                            <label>-->
<!--                                                <input type="checkbox">-->
<!--                                                <span class="fa fa-check"></span> Beni Hatırla-->
<!--                                            </label>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                    <div class="col-xs-6 text-right">-->
<!--                                        <p class="help-block"><a href="--><?php //echo base_url("sifremi-unuttum"); ?><!--">Şifremi Unuttum ?</a></p>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
                            <div class="row" style="display: flex;flex-wrap: wrap;justify-content: center">
                                <div class="g-recaptcha" data-sitekey="<?php echo $this->config->item('google_key') ?>"></div>
                                <button class="btn btn-primary pull-right margin-top-10">Giriş</button>
                            </div>

                        </form>
                        <!-- form login -->

                    </div>
                </div>

                <div class="clearfix"></div>
            </div>
        </div>
        <!-- end container -->
    </section>
    <!-- =-=-=-=-=-=-= Login Form   End =-=-=-=-=-=-= -->


</div>