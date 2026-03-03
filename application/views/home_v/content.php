<section class="wpo-hero-slider wpo-hero-slider-s1">
    <div class="swiper-container">
        <div class="swiper-wrapper">
            <?php foreach($slides as $slide){ ?>
                <div class="swiper-slide">
                    <div class="slide-inner slide-bg-image" data-background="<?= base_url("panel/uploads/slides_v/1960x938/".$slide->img_url); ?>">
                        <div class="gradient-overlay"></div>
                        <div class="vector-1"></div>
                        <div class="vector-2"></div>
                        <div class="vector-3"></div>
                        <div class="vector-4"></div>
                        <div class="vector-5"></div>
                        <div class="vector-6"></div>
                        <div class="vector-7"></div>
                        <div class="vector-8"></div>
                        <div class="container">
                            <div class="slide-content">
                                <div data-swiper-parallax="300" class="slide-title">
                                    <h2><?= $slide->title; ?></h2>
                                </div>
                                <div data-swiper-parallax="400" class="slide-text">
                                    <p><?= $slide->sub_title; ?></p>
                                </div>
                                <div class="clearfix"></div>
<!--                                <div data-swiper-parallax="500" class="slide-btns">-->
<!--                                    <a href="--><?//= base_url("hizmetlerimiz"); ?><!--" class="theme-btn-s2">--><?//= $this->lang->line('tumhizmetlerimiz'); ?><!--</a>-->
<!--                                </div>-->
                            </div>
                        </div>
                    </div> <!-- end slide-inner -->
                </div>
            <?php }?> <!-- end swiper-slide -->

<!--            <div class="swiper-slide">-->
<!--                <div class="slide-inner slide-bg-image" data-background="assets/images/slider/slide-ucak1.png">-->
<!--                    <div class="gradient-overlay"></div>-->
<!--                    <div class="vector-1"></div>-->
<!--                    <div class="vector-2"></div>-->
<!--                    <div class="vector-3"></div>-->
<!--                    <div class="vector-4"></div>-->
<!--                    <div class="vector-5"></div>-->
<!--                    <div class="vector-6"></div>-->
<!--                    <div class="vector-7"></div>-->
<!--                    <div class="vector-8"></div>-->
<!--                    <div class="container">-->
<!--                        <div class="slide-content">-->
<!--                            <div data-swiper-parallax="300" class="slide-title">-->
<!--                                <h2>Kaliteli Ürün, Sorunsuz Teslimat</h2>-->
<!--                            </div>-->
<!--                            <div data-swiper-parallax="400" class="slide-text">-->
<!--                                <p>Mühendislik, hammadde ve ticarette en iyi hizmeti sunarak işinizi bir adım öteye taşıyoruz.</p>-->
<!--                            </div>-->
<!--                            <div class="clearfix"></div>-->
<!--                            <div data-swiper-parallax="500" class="slide-btns">-->
<!--                                <a href="javascript:void(0);" class="theme-btn-s2">Tüm Hizmetler</a>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div> -->
<!--            </div> -->
        </div>
        <!-- end swiper-wrapper -->

        <!-- swipper controls -->
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>
<section class="wpo-about-section section-padding">
    <div class="container">
        <div class="wpo-about-section-wrapper">
            <div class="row align-items-center">
                <div class="col-xl-6 col-lg-12 col-md-12 col-12">
                    <div class="wpo-about-img wow fadeInLeftSlow" data-wow-duration="1500ms">
                        <div class="wpo-about-img-left">
                            <img src="assets/images/about/tonahakkinda1.png" alt="">
                        </div>
                        <div class="about-img-inner">
                            <div class="about-img-inner">
                                <img src="assets/images/about/5.jpg" class="mb-3">
                                <img src="assets/images/about/2.jpg" class="mb-3">
                            </div>
                            <img src="assets/images/about/tonahakkinda2.png" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12 col-md-12 col-12">
                    <div class="wpo-about-content wow fadeInRightSlow" data-wow-duration="1500ms">
                        <div class="wpo-about-content-top">
                            <h2><?= $this->lang->line('tonaeximhakkinda'); ?></h2>
                            <p><?= word_limiter($about->description, 40); ?></p>
                        </div>
                        <a href="<?= base_url("hakkimizda"); ?>" class="theme-btn-s2"><?= $this->lang->line('dahafazlabilgi'); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="partners-section section-padding" style="background-image: none">
    <h2 class="hidden"><?= $this->lang->line('istiraklerimiz'); ?></h2>
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="partner-grids partners-slider owl-carousel">
                    <div class="grid">
                        <a href="https://tonayapi.com.tr" target="_blank"><img src="assets/images/partner/tonayapilogo.png" alt></a>
                    </div>
                    <div class="grid">
                        <a href="https://kentyapias.com" target="_blank"><img src="assets/images/partner/kentyapi.png" alt></a>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- end container -->
</section>
<div class="wpo-service-area section-padding">
    <div class="container">
        <div class="wpo-section-title">
            <span><?= $this->lang->line('hizmetlerimiz'); ?></span>
            <h2><?= $this->lang->line('sinirlariasancozumler'); ?></h2>
        </div>
        <div class="wpo-service-wrap">
            <div class="row align-items-center">
                <?php foreach($services as $service){ ?>
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="wpo-service-item wow fadeInUp" data-wow-duration="1000ms">
                            <div class="wpo-service-img">
                                <i><img src="<?= base_url("panel/uploads/service_v/398x301/".$service->img_url); ?>" alt=""></i>
                            </div>
                            <div class="wpo-service-content">
                                <span><?= $this->lang->line('hizmetlerimiz'); ?></span>
                                <h2><?= $service->title; ?></h2>
                                <p><?= word_limiter(strip_tags($service->description), 11); ?></p>
                                <a href="<?= base_url("hizmetlerimiz/".$service->url); ?>"><?= $this->lang->line('dahafazlabilgi'); ?></a>
                            </div>
                        </div>
                    </div>
                <?php }?>
            </div>
            <div class="service-btn">
                <a class="theme-btn-s2" href="javascript:void(0);"><?= $this->lang->line('tumhizmetlerimiz'); ?></a>
            </div>
        </div>
    </div>
</div>
<section class="wpo-video-section" style="background-image: url(/assets/images/seperator1.png)">
    <div class="container">
        <div class="wpo-video-item">
            <div class="row">
                <div class="col-lg-6 col-md-8 col-12">
                    <div class="video-text-wrap">
                        <div class="wpo-viedo-text">
                            <h2><?= $this->lang->line('guvenilirticaret'); ?></h2>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div> <!-- end container -->
</section>
<section class="wpo-blog-section section-padding">
    <div class="container">
        <div class="wpo-section-title">
            <span><?= $this->lang->line('bizdenhaberler'); ?></span>
            <h2><?= $this->lang->line('sonhaberlervegelismeler'); ?></h2>
        </div>
        <div class="wpo-blog-items">
            <div class="row">
                <?php foreach($news_datas as $news_data){ ?>
                    <div class="col col-lg-4 col-md-6 col-12">
                        <div class="wpo-blog-item wow fadeInUp" data-wow-duration="1000ms">
                            <div class="wpo-blog-img">
                                <img src="<?= base_url("panel/uploads/news_v/418x273/".$news_data->img_url); ?>" alt="">
                            </div>
                            <div class="wpo-blog-content">
                                <div class="wpo-blog-content-top">
                                    <span><?= $this->lang->line('haberler'); ?></span>
                                    <h2><a href="<?= base_url("bizden-haberler/".$news_data->url."/".$news_data->id); ?>"><?= $news_data->title; ?></a>
                                    </h2>
                                    <p><?= word_limiter($news_data->description, 10); ?></p>
                                    <ul>
                                        <li><?= $news_data->createdAt; ?></li>
                                    </ul>
                                    <a class="b-btn" href="<?= base_url("bizden-haberler/".$news_data->url."/".$news_data->id); ?>"><?= $this->lang->line('dahafazlabilgi'); ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }?>
            </div>
        </div>
    </div> <!-- end container -->
</section>
