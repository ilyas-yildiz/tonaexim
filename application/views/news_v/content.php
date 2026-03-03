<section class="wpo-page-title">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="wpo-breadcumb-wrap">
                    <h2><?= $this->lang->line('bizdenhaberler'); ?></h2>
                    <ol class="wpo-breadcumb-wrap">
                        <li><a href="<?= base_url(); ?>"><?= $this->lang->line('anasayfa'); ?></a></li>
                        <li><?= $this->lang->line('bizdenhaberler'); ?></li>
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
<!-- start wpo-blog-single-section -->
<section class="wpo-blog-pg-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-lg-8 col-12">
                <div class="wpo-blog-content">
                    <?php foreach($datas as $data){ ?>
                        <div class="post format-standard-image">
                            <div class="entry-media">
                                <img src="<?= base_url("panel/uploads/news_v/868x514/".$data->img_url); ?>" alt="<?= $data->title; ?>">
                            </div>
                            <div class="entry-meta">
                                <ul>
                                    <li><i class="fi flaticon-user"></i> By <a href="#">Admin</a> </li>
                                    <li><i class="fi flaticon-calendar"></i> <?= $data->createdAt; ?></li>
                                </ul>
                            </div>
                            <div class="entry-details">
                            <h3><a href="<?= base_url("bizden-haberler/".$data->url."/".$data->lang_id); ?>"><?= $data->title; ?></a></h3>
                                <p><?= $data->description; ?></p>
                                <a href="<?= base_url("bizden-haberler/".$data->url."/".$data->lang_id); ?>" class="read-more"><?= $this->lang->line('dahafazlabilgi'); ?></a>
                            </div>
                        </div>
                    <?php }?>
                </div>
            </div>
            <div class="col col-lg-4">
                <div class="blog-sidebar">
                    <div class="widget search-widget">
                        <h3><?= $this->lang->line('haberarayin'); ?></h3>
                        <form>
                            <div>
                                <input type="text" class="form-control" placeholder="<?= $this->lang->line('ara'); ?>">
                                <button type="submit"><i class="ti-search"></i></button>
                            </div>
                        </form>
                    </div>
                    <div class="widget category-widget">
                        <h3><?= $this->lang->line('hizmetlerimiz'); ?></h3>
                        <ul>
                            <li><a class="active" href="<?= base_url("hizmetlerimiz/muhendislik-faaliyetleri"); ?>"><?= $this->lang->line('muhendislikfaaliyetleri'); ?></a></li>
                            <li><a href="<?= base_url("hizmetlerimiz/hammadde-tedarik-hizmetleri"); ?>"><?= $this->lang->line('hammaddetedarikhizmetleri'); ?></a></li>
                            <li><a href="<?= base_url("hizmetlerimiz/ithalat-ve-ihracat-operasyonlari"); ?>"><?= $this->lang->line('ithalatveihracat'); ?></a></li>
                            <li><a href="<?= base_url("hizmetlerimiz/perakende-urun"); ?>"><?= $this->lang->line('perakendeurun'); ?></a></li>
                            <li><a href="<?= base_url("hizmetlerimiz/tedarik-hizmetleri"); ?>"><?= $this->lang->line('tedarikhizmetleri'); ?></a></li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div> <!-- end container -->
</section>
<!-- end wpo-blog-single-section -->
