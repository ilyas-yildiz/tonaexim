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

    <!-- =-=-=-=-=-=-= Register Form =-=-=-=-=-=-= -->
    <section class="section-padding-80 white" id="register">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-sm-offset-3 col-md-6 col-md-offset-3">

                    <div class="box-panel">

                        <!-- buttons top -->
                        <a href="#" class="btn btn-default facebook"><i class="fa fa-facebook icons"></i> Facebook ile Kaydol</a>
                        <a href="#" class="btn btn-default google"><i class="fa fa-google-plus icons"></i> Google ile Kaydol</a>
                        <!-- end buttons top -->

                        <p class="text-center margin-top-10"><span class="span-line">veya</span>
                        </p>

                        <!-- form login -->
                        <form action="<?= base_url("panel/uye-kayit"); ?>" method="post">
                            <div class="form-group">
                                <label>Ad Soyad</label>
                                <input name="full_name" type="text" placeholder="Adınızı Soyadınızı Girin." class="form-control">
                            </div>
                            <div class="form-group">
                                <label>E-posta</label>
                                <input name="email" type="email" placeholder="Eposta Adresinizi Girin." class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Şifre</label>
                                <input name="password" type="password" placeholder="Şifrenizi Oluşturun." class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Şifre Tekrar</label>
                                <input name="re_password" type="password" placeholder="Şifrenizi Tekrar Girin." class="form-control">
                            </div>


                            <button class="btn btn-primary btn-lg btn-block">Create Account</button>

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