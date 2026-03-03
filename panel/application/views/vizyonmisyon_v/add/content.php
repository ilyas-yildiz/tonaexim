<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            <?= $pageName; ?>
        </h4>
    </div><!-- END column -->
    <div class="col-md-12">
        <div class="widget">
            <div class="widget-body">
                <form action="<?php echo base_url("vizyonmisyon/save"); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Vizyon</label>
                        <input class="form-control" placeholder="Vizyon" name="title1" disabled>
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("title"); ?></small>
                        <?php } ?>
                    </div>

                    <div class="form-group">
                        <label>Açıklama</label>
                        <textarea name="vision" id="description1" class="m-0 editor" data-options="{height: 250}"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Misyon</label>
                        <input class="form-control" placeholder="Misyon" name="title2" disabled>
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("title"); ?></small>
                        <?php } ?>
                    </div>

                    <div class="form-group">
                        <label>Açıklama</label>
                        <textarea name="mission" id="description2" class="m-0 editor" data-options="{height: 250}"></textarea>
                    </div>



                    <button type="submit" class="btn btn-primary btn-md btn-outline">Kaydet</button>
                    <a href="<?php echo base_url("vizyonmisyon"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                </form>
            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->
</div>