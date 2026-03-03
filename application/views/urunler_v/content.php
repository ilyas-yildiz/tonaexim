<section class="wpo-page-title">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="wpo-breadcumb-wrap">
                    <h2><?= $this->lang->line('urunler'); ?></h2>
                    <ol class="wpo-breadcumb-wrap">
                        <li><a href="<?= base_url(); ?>"><?= $this->lang->line('anasayfa'); ?></a></li>
                        <li><?= $this->lang->line('anasayfa'); ?></li>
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
<!-- start of wpo-project-section -->
<section class="wpo-project-section-s3 pt-120 section-padding">
    <div class="container">
        <div class="wpo-section-title">
            <!--            <span>Doğal Taş</span>-->
            <h2><?= $category_title; ?></h2>
        </div>

        <div class="wpo-project-wrapper">
            <div class="row justify-content-center">
                <?php foreach ($uruns as $urun) { ?>
                    <?php if ($urun->lang_id == 46) { ?>
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="wpo-project-item wow fadeInUp" data-wow-duration="1000ms">
                                <div class="wpo-project-img">
                                    <img src="<?= base_url("panel/uploads/product_v/images/" . GetOneCell("urunler", array("id" => $urun->lang_id), "url") . "/475x367/" . GetOneCell("images", array("gallery_id" => $urun->lang_id), "url")); ?>"
                                         alt="">
                                    <div class="wpo-project-hidden-text">
<!--                                        <div class="thumb"><span>--><?//= $this->lang->line('dogaltas'); ?><!--</span></div>-->
                                        <h2><?= GetOneCell("images", array("gallery_id" => $urun->lang_id), "title"); ?></h2>
                                        <a href="https://www.petrolofisi.com.tr/en/lubricants" target="_blank"><?= $this->lang->line('dahafazlabilgi'); ?></a>
                                    </div>
                                </div>
                                <div class="wpo-service-content" style="margin-top: 5%">
                                    <h3 style="font-weight: bold"><?php if($this->session->userdata("flang") == "tr"){
                                        echo GetOneCell("images", array("gallery_id" => $urun->lang_id), "title");
                                        }elseif($this->session->userdata("flang") == "en"){
                                        echo "Petrol Ofisi Lubricants";
                                        }elseif($this->session->userdata("flang") == "fr"){
                                        echo "Petrol Ofisi Lubrifiants";
                                        }?></h3>
                                    <a href="https://www.petrolofisi.com.tr/en/lubricants" target="_blank"><?= $this->lang->line('dahafazlabilgi'); ?></a>
                                </div>
                            </div>
                        </div>
                    <?php }elseif($urun->lang_id == 45){ ?>
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="wpo-project-item wow fadeInUp" data-wow-duration="1000ms">
                                <div class="wpo-project-img">
                                    <img src="<?= base_url("panel/uploads/product_v/images/" . GetOneCell("urunler", array("id" => $urun->lang_id), "url") . "/475x367/" . GetOneCell("images", array("gallery_id" => $urun->lang_id), "url")); ?>"
                                         alt="">
                                    <div class="wpo-project-hidden-text">
                                        <!--                                        <div class="thumb"><span>--><?//= $this->lang->line('dogaltas'); ?><!--</span></div>-->
                                        <h2><?= GetOneCell("images", array("gallery_id" => $urun->lang_id), "title"); ?></h2>
                                        <a href="https://www.ferrafilter.com/" target="_blank"><?= $this->lang->line('dahafazlabilgi'); ?></a>
                                    </div>
                                </div>
                                <div class="wpo-service-content" style="margin-top: 5%">
                                    <h3 style="font-weight: bold"><?= GetOneCell("images", array("gallery_id" => $urun->lang_id), "title"); ?></h3>
                                    <a href="https://www.ferrafilter.com/" target="_blank"><?= $this->lang->line('dahafazlabilgi'); ?></a>
                                </div>
                            </div>
                        </div>
                        <? }else { ?>
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="wpo-project-item wow fadeInUp" data-wow-duration="1000ms">
                                <div class="wpo-project-img">
                                    <img src="<?= base_url("panel/uploads/product_v/images/" . GetOneCell("urunler", array("id" => $urun->lang_id), "url") . "/475x367/" . GetOneCell("images", array("gallery_id" => $urun->lang_id), "url")); ?>"
                                         alt="">
                                    <div class="wpo-project-hidden-text">
                                        <div class="thumb"><span><?= $this->lang->line('dogaltas'); ?></span></div>
                                        <h2><?= $urun->title; ?></h2>
                                        <a href="<?= base_url("urundetay/" . $urun->url); ?>"><?= $this->lang->line('dahafazlabilgi'); ?></a>
                                    </div>
                                </div>
                                <div class="wpo-service-content" style="margin-top: 5%">
                                    <h3 style="font-weight: bold"><?= $urun->title; ?></h3>
                                    <a href="<?= base_url("urundetay/" . $urun->url); ?>"><?= $this->lang->line('dahafazlabilgi'); ?></a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                <?php } ?>

            </div>
        </div>
    </div>
</section>