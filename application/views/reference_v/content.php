<section class="wpo-page-title">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="wpo-breadcumb-wrap">
                    <h2><?= $this->lang->line('ortaklarimiz'); ?></h2>
                    <ol class="wpo-breadcumb-wrap">
                        <li><a href="<?= base_url(); ?>"><?= $this->lang->line('anasayfa'); ?></a></li>
                        <li><?= $this->lang->line('ortaklarimiz'); ?></li>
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
<div class="wpo-service-area section-padding">
    <div class="container">
        <div class="wpo-section-title">
            <h2><?= $this->lang->line('ortaklarimiz'); ?></h2>
        </div>
        <div class="wpo-service-wrap">

                <?php foreach($references as $index => $reference){ ?>
                    <?php if($index % 3 == 0): ?>
                <div class="row align-items-center justify-content-center mt-5 pb-5">
                    <?php endif; ?>
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="wpo-service-item wow fadeInUp" data-wow-duration="1000ms">
                            <div class="wpo-service-img">
                                <a href="<?= $reference->external_link; ?>" target="_blank">
                                    <i><img src="<?= base_url("panel/uploads/reference_v/600x455/".$reference->img_url); ?>" alt=""></i>
                                </a>
                            </div>

                        </div>
                    </div>
                    <?php if(($index + 1) % 3 == 0 || ($index + 1) == count($references)):?>
                        </div>
                    <?php endif;?>
                <?php }?>

        </div>
    </div>
</div>
