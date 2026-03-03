<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            <b><?= @$items[0]->title;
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
                    <form action="<?= base_url("nedenbiz/update/$ilk_id/$id/$db_lang->lang/$index"); ?>" method="post"
                          enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Başlık 1</label>
                            <input class="form-control" placeholder="Başlık 1" name="title1"
                                   value="<?php echo @$items[$index]->title1; ?>">
                            <?php if (isset($form_error[$index])) { ?>
                                <small class="pull-right input-form-error"> <?php echo form_error("title1"); ?></small>
                            <?php } ?>
                        </div>
                        <div class="form-group">
                            <label>Açıklama 1</label>
                            <textarea name="description1" id="description<?= $index; ?>1" class="m-0 editor" data-options="{height: 250}"><?php echo @$items[$index]->description1; ?></textarea>
                            <?php if (isset($form_error[$index])) { ?>
                                <small class="pull-right input-form-error"> <?php echo form_error("description1"); ?></small>
                            <?php } ?>
                        </div>
                        <div class="form-group">
                            <label>Başlık 2</label>
                            <input class="form-control" placeholder="Başlık 2" name="title2"
                                   value="<?php echo @$items[$index]->title2; ?>">
                            <?php if (isset($form_error[$index])) { ?>
                                <small class="pull-right input-form-error"> <?php echo form_error("title2"); ?></small>
                            <?php } ?>
                        </div>
                        <div class="form-group">
                            <label>Açıklama 2</label>
                            <textarea name="description2" id="description<?= $index; ?>2" class="m-0 editor" data-options="{height: 250}"><?php echo @$items[$index]->description2; ?></textarea>
                            <?php if (isset($form_error[$index])) { ?>
                                <small class="pull-right input-form-error"> <?php echo form_error("description2"); ?></small>
                            <?php } ?>
                        </div>
                        <div class="form-group">
                            <label>Başlık 3</label>
                            <input class="form-control" placeholder="Başlık 3" name="title3"
                                   value="<?php echo @$items[$index]->title3; ?>">
                            <?php if (isset($form_error[$index])) { ?>
                                <small class="pull-right input-form-error"> <?php echo form_error("title3"); ?></small>
                            <?php } ?>
                        </div>
                        <div class="form-group">
                            <label>Açıklama 3</label>
                            <textarea name="description3" id="description<?= $index; ?>3" class="m-0 editor" data-options="{height: 250}"><?php echo @$items[$index]->description3; ?></textarea>
                            <?php if (isset($form_error[$index])) { ?>
                                <small class="pull-right input-form-error"> <?php echo form_error("description3"); ?></small>
                            <?php } ?>
                        </div>
                        <div class="row">

                            <div class="col-md-1 image_upload_container">
                                <img src="<?php echo get_picture($viewFolder, @$items[$index]->img_url1, "128x128"); ?>" alt=""
                                     class="img-responsive">
                            </div>

                            <div class="col-md-9 form-group image_upload_container">
                                <label>Görsel 1 Seçiniz</label>
                                <input type="file" name="img_url1" class="form-control">
                            </div>

                        </div>
                        <div class="row">

                            <div class="col-md-1 image_upload_container">
                                <img src="<?php echo get_picture($viewFolder, @$items[$index]->img_url2, "128x128"); ?>" alt=""
                                     class="img-responsive">
                            </div>

                            <div class="col-md-9 form-group image_upload_container">
                                <label>Görsel 2 Seçiniz</label>
                                <input type="file" name="img_url2" class="form-control">
                            </div>

                        </div>
                        <div class="row">

                            <div class="col-md-1 image_upload_container">
                                <img src="<?php echo get_picture($viewFolder, @$items[$index]->img_url3, "128x128"); ?>" alt=""
                                     class="img-responsive">
                            </div>

                            <div class="col-md-9 form-group image_upload_container">
                                <label>Görsel 3 Seçiniz</label>
                                <input type="file" name="img_url3" class="form-control">
                            </div>

                        </div>
                        <div class="row">

                            <div class="col-md-1 image_upload_container">
                                <img src="<?php echo get_picture($viewFolder, @$items[$index]->img_url4, "128x128"); ?>" alt=""
                                     class="img-responsive">
                            </div>

                            <div class="col-md-9 form-group image_upload_container">
                                <label>Görsel 4 Seçiniz</label>
                                <input type="file" name="img_url4" class="form-control">
                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary btn-md btn-outline">Güncelle</button>
                        <a href="<?php echo base_url("nedenbiz"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                    </form>
                </div><!-- .widget-body -->
            </div><!-- .widget -->
        </div><!-- END column -->
    <?php } ?>
</div>