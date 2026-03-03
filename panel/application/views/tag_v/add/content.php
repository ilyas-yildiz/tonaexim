<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            Yeni Etiket Ekle
        </h4>
    </div><!-- END column -->
    <div class="col-md-12">
        <div class="widget">
            <div class="widget-body">
                <form action="<?php echo base_url("tag/save"); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Etiket Adı</label>
                        <input class="form-control" placeholder="Etiket Adı" name="title">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("title"); ?></small>
                        <?php } ?>
                    </div>
                    <button type="submit" class="btn btn-primary btn-md btn-outline">Kaydet</button>
                    <a href="<?php echo base_url("tag"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                </form>
            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->
</div>