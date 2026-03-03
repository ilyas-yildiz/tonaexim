<section class="wpo-page-title">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="wpo-breadcumb-wrap">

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
<section class="wpo-blog-single-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-lg-8 col-12">
                <div class="wpo-blog-content">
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
                        <h2><?= $data->title; ?></h2>
                        <p><?= $data->description; ?></p>
                    </div>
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
                            <?php foreach($services as $service){ ?>
                                <li><a href="<?= base_url("hizmetlerimiz/".$service->url."/".$service->id); ?>"><?= $service->title; ?></a></li>
                            <?php }?>

                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div> <!-- end container -->
</section>
<section class="wpo-shop-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="shop-grids clearfix">
                   <?php foreach($images as $image){ ?>
                       <div class="grid">
                           <div class="img-holder">
                               <a href="<?= base_url("panel/uploads/galleries_v/images/".GetOneCell("galleries", array("isActive" => 1, "id" => $image->gallery_id), "folder_name")."/resize_images/".$image->url); ?>" class="popup-link">
                                   <img src="<?= base_url("panel/uploads/galleries_v/images/".GetOneCell("galleries", array("isActive" => 1, "id" => $image->gallery_id), "folder_name")."/475x367/".$image->url); ?>">
                               </a>
                           </div>
                       </div>
                   <?php }?>
                
                </div>

            </div>
        </div>
    </div> <!-- end container -->
</section>
