<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            <?php echo "<b>{$items[0]->title}</b> kaydını düzenliyorsunuz"; ?>
        </h4>
    </div><!-- END column -->

    <?php foreach($db_langs as $index => $db_lang){ //db'de kaç aktif lang varsa o kadar bu formdan getirecek.
    $ilk_id  = @$items[0]->id; //bu sabit. döngünün dışına da alınabilir. update butonuna basılan dile ait içeriğin kendisi.
    $id      = (empty($items[$index]->id)) ? 0 : $items[$index]->id; //burada eğer dile ait bir içerik yoksa ve şimdi girilecekse id değeri boş geliyor haliyle. o yüzden boş ise 0 diyelim. controllerda çekerken de 0 ise yeni dile ait içerik girildiğini anlarız.
    ?>
    <?php if($index %2 == 0){?>
    <div class="row">
        <?php } ?>
    <div class="col-md-12 content-container">
        <div class="widget">
            <div class="widget-body">
                DİL: <p style="padding-bottom: 10px;font-weight: bold;text-transform: uppercase;display: inline-block"><?= $db_lang->lang; ?></p>
                <form action="<?= base_url("about/update/$ilk_id/$id/$db_lang->lang/$index"); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Başlık</label>
                        <input 
                                class="form-control"
                                placeholder="Başlık" 
                                name="title"
                                value="<?php echo isset($form_error) ? set_value("title") : @$items[$index]->title; ?>">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("title"); ?></small>
                        <?php } ?>
                    </div>


                    <div class="form-group">
                        <label>Açıklama</label>
                        <textarea id="description-<?= $index; ?>" class="m-0 editor" name="description" data-options="{height: 250}" ><?php echo isset($form_error) ? set_value("description") : @$items[$index]->description; ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-md btn-outline">Güncelle</button>
                    <a href="<?php echo base_url("about"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                </form>
            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->
        <?php if($index %2 !== 0){?>
            </div>
        <?php } ?>
    <?php }?>
</div>