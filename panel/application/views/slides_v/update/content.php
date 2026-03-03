<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            <b><?= $items[0]->title;
                ?></b> kaydını düzenliyorsunuz
        </h4>
    </div><!-- END column -->
    <?php foreach ($db_langs as $index => $db_lang) { //db'de kaç aktif lang varsa o kadar bu formdan getirecek.
        $ilk_id = @$items[0]->id; //bu sabit. döngünün dışına da alınabilir. update butonuna basılan dile ait içeriğin kendisi.
        $id     = (empty($items[$index]->id)) ? 0 : $items[$index]->id; //burada eğer dile ait bir içerik yoksa ve şimdi girilecekse id değeri boş geliyor haliyle. o yüzden boş ise 0 diyelim. controllerda çekerken de 0 ise yeni dile ait içerik girildiğini anlarız.
        ?>
        <div class="col-md-6">
            <div class="widget">
                <div class="widget-body">
                    DİL: <p style="padding-bottom: 10px;font-weight: bold;text-transform: uppercase;display: inline-block"><?= $db_lang->lang; ?></p>
                    <form action="<?= base_url("slides/update/$ilk_id/$id/$db_lang->lang/$index"); ?>" method="post"
                          enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Başlık</label>
                            <input class="form-control" placeholder="Başlık" name="title"
                                   value="<?php echo @$items[$index]->title; ?>">
                            <?php if (isset($form_error[$index])) { ?>
                                <small class="pull-right input-form-error"> <?php echo form_error("title"); ?></small>
                            <?php } ?>
                        </div>
                        <div class="form-group">
                            <label>Alt Başlık</label>
                            <input class="form-control" placeholder="Alt Başlık" name="sub_title"
                                   value="<?php echo @$items[$index]->sub_title; ?>">
                            <?php if (isset($form_error[$index])) { ?>
                                <small class="pull-right input-form-error"> <?php echo form_error("sub_title"); ?></small>
                            <?php } ?>
                        </div>

                        <div class="row">

                            <div class="col-md-1 image_upload_container">
                                <img src="<?php echo get_picture($viewFolder, @$items[$index]->img_url, "128x128"); ?>" alt=""
                                     class="img-responsive">
                            </div>

                            <div class="col-md-9 form-group image_upload_container">
                                <label>Görsel Seçiniz</label>
                                <input type="file" name="img_url" class="form-control">
                            </div>

                        </div>

<!--                        <div class="button-information-container" style="display: block">-->
<!--                            <div class="form-group">-->
<!--                                <label>URL Bilgisi</label>-->
<!--                                <input class="form-control" placeholder="Butona basıldığında gidilecek olan URL Bilgisi"-->
<!--                                       name="button_url" value="--><?php //echo @$items[$index]->button_url; ?><!--">-->
<!--                            </div>-->
<!--                        </div>-->

                        <button type="submit" class="btn btn-primary btn-md btn-outline">Güncelle</button>
                        <a href="<?php echo base_url("slides"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                    </form>
                </div><!-- .widget-body -->
            </div><!-- .widget -->
        </div><!-- END column -->
    <?php } ?>
</div>