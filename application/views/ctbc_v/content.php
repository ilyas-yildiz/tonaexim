<section class="wpo-page-title">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="wpo-breadcumb-wrap">
                    <h2><?= $this->lang->line('ctbckamerun'); ?></h2>
                    <ol class="wpo-breadcumb-wrap">
                        <li><a href="<?= base_url(); ?>"><?= $this->lang->line('anasayfa'); ?></a></li>
                        <li><?= $this->lang->line('ctbckamerun'); ?></li>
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
                <?php foreach($datas as $data){ ?>
                <div class="col-lg-8 col-12 mx-auto">
                    <div class="wpo-service-single-wrap">
                        <div class="wpo-service-single-item mt-50">
                            <h4><?= $data->title; ?></h4>
                            <h5><?= $data->description; ?></h5>
                            <?php if(!empty($data->youtube_url)){
                                echo $data->youtube_url;
                            }else{?>
                                <video controls width="565" height="350">
                                    <source src="<?= base_url("panel/uploads/ctbc_v/dosyalar/" . $data->file_url); ?>" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                    <hr>
            <?php }?>
        </div>

    </div>
</div>
<!-- wpo-service-single-area end -->
