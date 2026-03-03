<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            <b><?= $items[0]->title;
            ?></b> kaydını düzenliyorsunuz
        </h4>
    </div><!-- END column -->
    <?php foreach($db_langs as $index => $db_lang){ //db'de kaç aktif lang varsa o kadar bu formdan getirecek.
       $ilk_id  = @$items[0]->id; //bu sabit. döngünün dışına da alınabilir. update butonuna basılan dile ait içeriğin kendisi.
       $id      = (empty($items[$index]->id)) ? 0 : $items[$index]->id; //burada eğer dile ait bir içerik yoksa ve şimdi girilecekse id değeri boş geliyor haliyle. o yüzden boş ise 0 diyelim. controllerda çekerken de 0 ise yeni dile ait içerik girildiğini anlarız.
    ?>
        <div class="col-md-6">
            <div class="widget">
                <div class="widget-body">
                    DİL: <p style="padding-bottom: 10px;font-weight: bold;text-transform: uppercase;display: inline-block"><?= $db_lang->lang; ?></p>
                    <form action="<?= base_url("news/update/$ilk_id/$id/$db_lang->lang/$index"); ?>" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Başlık</label>
                            <input class="form-control" placeholder="Başlık" name="title" value="<?= @$items[$index]->title; ?>">
                            <?php if(isset($form_error[$index])){ ?>
                                <small class="pull-right input-form-error"> <?= form_error("title"); ?></small>
                            <?php } ?>
                        </div>
                        <div class="form-group">
                            <label>Özet</label>
                            <input class="form-control" placeholder="Haber Özeti" name="news_abstract" value="<?= @$items[$index]->news_abstract; ?>">
                            <?php if(isset($form_error[$index])){ ?>
                                <small class="pull-right input-form-error"> <?= form_error("news_abstract"); ?></small>
                            <?php } ?>
                        </div>
                        <div class="form-group">
                            <label>Galeri Ekle</label>
                            <select class="form-control" name="gallery_id" id="add_gallery">
                                <option value="">Seç</option>
                                <?php foreach($galleries as $gallery){ ?>
                                    <option value="<?= $gallery->id; ?>" <?= ($gallery->id == @$items[$index]->gallery_id) ? "selected" : ""; ?>><?= $gallery->title; ?></option>
                                <?php }?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Açıklama</label>
                            <textarea name="description" class="m-0 editor" id="description-<?= $index; ?>" rows="10" cols="80"><?= @$items[$index]->description; ?></textarea>
                        </div>

                        <?php if(isset($form_error[$index])){ ?>

                            <div class="row">

                                <div class="col-md-1 image_upload_container">
                                    <img src="<?= base_url("uploads/$viewFolder/128x128/".@$items[$index]->img_url); ?>" alt="" class="img-responsive">
                                </div>
                                <div class="form-group image_upload_container">
                                    <label>Görsel Seçiniz</label>
                                    <input type="file" name="img_url" class="form-control">
                                </div>
                            </div>

                        <?php } else { ?>

                            <div class="row">

                                <div class="col-md-1 image_upload_container">
                                    <img src="<?= get_picture($viewFolder, @$items[$index]->img_url, "128x128"); ?>" alt="" class="img-responsive">
                                </div>

                                <div class="col-md-9 form-group image_upload_container">
                                    <label>Görsel Seçiniz</label>
                                    <input type="file" name="img_url" class="form-control">
                                </div>

                            </div>

                        <?php } ?>

                        <button type="submit" class="btn btn-primary btn-md btn-outline">Güncelle</button>
                        <a href="<?= base_url("news"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                    </form>
                </div><!-- .widget-body -->
            </div><!-- .widget -->
        </div><!-- END column -->
    <?php }?>

</div>