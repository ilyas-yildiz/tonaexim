<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            <?= $pageName; ?>
        </h4>
    </div><!-- END column -->
    <div class="col-md-12">
        <div class="widget">
            <div class="widget-body">
                <form action="<?php echo base_url("neleryapiyoruz/save"); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Başlık</label>
                        <input class="form-control" placeholder="Başlık" name="title">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("title"); ?></small>
                        <?php } ?>
                    </div>

                    <div class="form-group">
                        <label>Açıklama</label>
                        <textarea name="description" id="description" class="m-0 editor" data-options="{height: 250}"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Görsel Ekle</label>
                        <label style="color: red;font-size: 12px;font-weight: 700">(1. Görsel: 500x363, 2. Görsel: 247x169, 3. Görsel: 299x212)</label>
                        <input type="file" name="img_url" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary btn-md btn-outline">Kaydet</button>
                    <a href="<?php echo base_url("neleryapiyoruz"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                </form>
            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->
</div>