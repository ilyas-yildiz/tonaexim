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
                            <li class="active"><?= $pageName; ?></li>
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

    <!-- =-=-=-=-=-=-= Register Form =-=-=-=-=-=-= -->
    <section class="section-padding-10 white" id="register">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-sm-offset-3 col-md-6 col-md-offset-3">

                    <div class="box-panel">

                        <!-- buttons top -->
                        <!--                        <a href="#" class="btn btn-default facebook"><i class="fa fa-facebook icons"></i> Facebook ile Kaydol</a>-->
                        <!--                        <a href="#" class="btn btn-default google"><i class="fa fa-google-plus icons"></i> Google ile Kaydol</a>-->
                        <!-- end buttons top -->

                        <!--                        <p class="text-center margin-top-10"><span class="span-line">veya</span></p>-->

                        <!-- form login -->
                        <form action="<?= base_url("uye-guncelleme/".$datas->id); ?>" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label>Ad Soyad</label>
                                <input name="full_name" type="text" placeholder="Adınızı Soyadınızı Girin." class="form-control" value="<?= isset($form_error) ? set_value("full_name") : $datas->full_name; ?>">
                                <?php if(isset($form_error)){?>
                                    <small class="input-form-error pull-right"><?= form_error("full_name"); ?></small>
                                <?php } ?>
                            </div>
                            <div class="form-group">
                                <label>E-posta</label>
                                <input name="email" type="email" placeholder="Eposta Adresinizi Girin." class="form-control" value="<?= isset($form_error) ? set_value("email") : $datas->email; ?>" required>
                                <?php if(isset($form_error)){?>
                                    <small class="input-form-error pull-right"><?= form_error("email"); ?></small>
                                <?php } ?>
                            </div>
                            <div class="form-group">
                                <label>Profil Fotoğrafı Ekleyin</label>
                                <input type="file" name="img_url" class="dropify" data-default-file="<?= empty($datas->img_url) ? base_url('assets/images/logo/default_image.jpg') : base_url('panel/uploads/user_v/128x128/'.$datas->img_url); ?>">
                                <?php if(isset($form_error)){ ?>
                                    <small class="pull-right input-form-error"> <?php echo form_error("img_url"); ?></small>
                                <?php } ?>
                            </div>

                            <button class="btn btn-primary btn-lg btn-block">Gönder</button>

                        </form>
                        <!-- form login -->

                    </div>
                </div>

                <div class="clearfix"></div>
            </div>
        </div>
        <!-- end container -->
    </section>
    <!-- =-=-=-=-=-=-= Register Form End =-=-=-=-=-=-= -->



</div>