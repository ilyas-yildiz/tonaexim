<section class="wpo-page-title">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="wpo-breadcumb-wrap">
                    <h2><?= $this->lang->line('baskaninmesaji'); ?></h2>
                    <ol class="wpo-breadcumb-wrap">
                        <li><a href="<?= base_url(); ?>"><?= $this->lang->line('anasayfa'); ?></a></li>
                        <li><?= $this->lang->line('baskaninmesaji'); ?></li>
                    </ol>
                </div>
            </div>
        </div> <!-- end row -->
    </div> <!-- end container -->
    <div class="vector-1"></div>
    <div class="vector-2"></div>
    <div class="vector-3"></div>
    <div class="vector-4"></div>
    <div class="vector-5"></div>
    <div class="vector-6"></div>
    <div class="vector-7"></div>
    <div class="vector-8"></div>
</section>
<!-- end page-title -->
<!-- wpo-service-single-area start -->
<div class="wpo-service-single-area section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-12 mx-auto">
                <div class="wpo-service-single-wrap">
                    <div class="wpo-service-single-item">
                        <div class="wpo-service-single-main-img">
                            <img src="<?= base_url("assets/images/service-single/baskaninmesaji.jpg"); ?>" alt="">
                        </div>

                    </div>
                    <div class="wpo-service-single-item mb-0">
                        <div class="wpo-service-single-title">
                            <h3>Ahmet Demirtaş</h3>
                        </div>
                        <?= $messages->description; ?>
                        <div class="wpo-service-single-title mt-5">
                            <h6 style="font-size: 16px">Ahmet Demirtaş</h6>
                            <h6 style="font-size: 16px"><?= $this->lang->line('yonetimkurulubaskani'); ?></h6>
                        </div>

                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
<!-- wpo-service-single-area end -->
