<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            <?php echo "<b>$item->title</b> kaydını düzenliyorsunuz"; ?>
        </h4>
    </div><!-- END column -->
    <div class="col-md-12">
        <div class="widget">
            <div class="widget-body">
                <form action="<?php echo base_url("home/update/$item->id"); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Başlık</label>
                        <input class="form-control" placeholder="Başlık" name="title" value="<?php echo $item->title; ?>">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("title"); ?></small>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>Açıklama</label>
                        <textarea name="description" class="m-0 editor" id="description" rows="10" cols="80"><?php echo $item->description; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="control-demo-6" class="">Haberin Türü</label>
                        <div id="control-demo-6" class="">
                           <?php if(isset($form_error)) { ?>
                               <select class="form-control home_type_select" name="home_type">
                                   <option <?php echo ($home_type == "image") ? "selected" : ""; ?> value="image">Resim</option>
                                   <option <?php echo ($home_type == "video") ? "selected" : ""; ?> value="video">Video</option>
                               </select>
                           <?php } else { ?>
                               <select class="form-control home_type_select" name="home_type">
                                   <option <?php echo ($item->home_type == "image") ? "selected" : ""; ?> value="image">Resim</option>
                                   <option <?php echo ($item->home_type == "video") ? "selected" : ""; ?> value="video">Video</option>
                               </select>
                           <?php } ?>
                        </div>
                    </div><!-- .form-group -->

                    <?php if(isset($form_error)){ ?>

                        <div class="row">

                            <div class="col-md-1 image_upload_container">
                                <img src="<?php echo base_url("uploads/$viewFolder/80x80/$item->img_url"); ?>" alt="" class="img-responsive">
                            </div>

                            <div class="form-group image_upload_container" style="display: <?php echo ($home_type == "image") ? "block" : "none"; ?>">
                                <label>Görsel Seçiniz</label>
                                <input type="file" name="img_url" class="form-control">
                            </div>


                        </div>

                        <div class="form-group video_url_container" style="display: <?php echo ($home_type == "video") ? "block" : "none"; ?>">
                            <label>Video URL</label>
                            <input class="form-control" placeholder="Video bağlantısını buraya yapıştırınız" name="video_url">
                            <?php if(isset($form_error)){ ?>
                                <small class="pull-right input-form-error"> <?php echo form_error("video_url"); ?></small>
                            <?php } ?>
                        </div>


                    <?php } else { ?>

                        <div class="row">
                            
                            <div class="col-md-1 image_upload_container">
                                <img src="<?php echo get_picture($viewFolder, $item->img_url, "80x80"); ?>" alt="" class="img-responsive">
                            </div>
                            
                            <div class="col-md-9 form-group image_upload_container" style="display: <?php echo ($item->home_type == "image") ? "block" : "none"; ?>">
                                <label>Görsel Seçiniz</label>
                                <input type="file" name="img_url" class="form-control">
                            </div>
                            
                        </div>

                        <div class="form-group video_url_container" style="display: <?php echo ($item->home_type == "video") ? "block" : "none"; ?>">
                            <label>Video URL</label>
                            <input class="form-control" placeholder="Video bağlantısını buraya yapıştırınız" name="video_url" value="<?php echo $item->video_url; ?>">
                        </div>


                    <?php } ?>

                    <button type="submit" class="btn btn-primary btn-md btn-outline">Güncelle</button>
                    <a href="<?php echo base_url("home"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                </form>
            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->
</div>