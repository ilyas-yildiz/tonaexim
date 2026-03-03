<div class="wpo-project-single-area section-padding">

    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-12">
                <div class="wpo-project-single-wrap">
                    <div class="wpo-project-single-item">
                        <div class="sortable-gallery">
                            <div class="row portfolio-grids gallery-container clearfix">
                                <h2><?= $this->lang->line('urunlerimiz'); ?></h2>
                                <?php foreach ($uruns as $index => $item): ?>
                                    <!-- Satır başı: Eğer index 4'ün katıysa yeni bir row başlat -->
                                    <?php if ($index % 4 == 0): ?>
                                        <div class="row mb-3">
                                    <?php endif; ?>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="img-holder">
                                            <a href="<?= base_url("panel/uploads/product_v/images/".GetOneCell("urunler", array("id" => $item->gallery_id), "url")."/950x634/".$item->url); ?>" class="fancybox"
                                               data-fancybox-group="gall-1">
                                                <img src="<?= base_url("panel/uploads/product_v/images/".GetOneCell("urunler", array("id" => $item->gallery_id), "url")."/475x367/".$item->url); ?>" alt="<?= $item->title; ?>"
                                                     title="<?= $item->title; ?>"
                                                     class="img img-responsive">
                                                <div class="hover-content">
                                                    <i class="ti-plus"></i>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="urunler-detay">
                                            <span style="display: <?= (empty($item->title)) ? "none !important" : "block !important"; ?>"><?= $item->title; ?></span>
                                            <h2><?= $item->title; ?></h2>
                                        </div>
                                    </div>
                                    <!-- Satır sonu: Eğer index+1 4'ün katıysa veya son elemansa row'u kapat -->
                                    <?php if (($index + 1) % 4 == 0 || $index + 1 == count($uruns)): ?>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>