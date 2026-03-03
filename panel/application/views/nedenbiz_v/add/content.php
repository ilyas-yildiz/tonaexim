<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            Yeni Neden Biz Ekle
        </h4>
    </div><!-- END column -->
    <div class="col-md-12">
        <div class="widget">
            <div class="widget-body">
                <form action="<?php echo base_url("nedenbiz/save"); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Başlık 1</label>
                        <input class="form-control" placeholder="Başlık" name="title1">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("title1"); ?></small>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>Açıklama 1</label>
                        <textarea name="description1" id="description1" class="m-0 editor" data-options="{height: 250}"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Başlık 2</label>
                        <input class="form-control" placeholder="Başlık" name="title2">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("title2"); ?></small>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>Açıklama 2</label>
                        <textarea name="description2" id="description2" class="m-0 editor" data-options="{height: 250}"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Başlık 3</label>
                        <input class="form-control" placeholder="Başlık" name="title3">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("title3"); ?></small>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>Açıklama 3</label>
                        <textarea name="description3" id="description3" class="m-0 editor" data-options="{height: 250}"></textarea>
                    </div>
                    <div class="form-group image_upload_container">
                        <label>Görsel 1 Seçiniz</label>
                        <input type="file" name="img_url1" class="form-control">
                        <label>Görsel 2 Seçiniz</label>
                        <input type="file" name="img_url2" class="form-control">
                        <label>Görsel 3 Seçiniz</label>
                        <input type="file" name="img_url3" class="form-control">
                        <label>Görsel 4 Seçiniz</label>
                        <input type="file" name="img_url4" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary btn-md btn-outline">Kaydet</button>
                    <a href="<?php echo base_url("nedenbiz"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                </form>
            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->
</div>