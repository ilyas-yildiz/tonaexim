<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            <?php echo "<b>Vizyon Misyon</b> kaydını düzenliyorsunuz"; ?>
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
                <form action="<?= base_url("vizyonmisyon/update/$id"); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Vizyon</label>
                        <input 
                                class="form-control"
                                placeholder="Vizyon"
                                name="title1"
                                value="Vizyon"
                        disabled>
                    </div>
                    <div class="form-group">
                        <label>Açıklama</label>
                        <textarea id="description-<?= $index; ?>" class="m-0 editor" name="vision" data-options="{height: 250}" >
                            <?php echo isset($form_error) ? set_value("vision") : @$items[$index]->vision; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Misyon</label>
                        <input
                                class="form-control"
                                placeholder="Misyon"
                                name="title2"
                                value="Misyon"
                        disabled>
                    </div>
                    <div class="form-group">
                        <label>Açıklama</label>
                        <textarea id="description-1<?= $index; ?>" class="m-0 editor" name="mission" data-options="{height: 250}" >
                            <?php echo isset($form_error) ? set_value("mission") : @$items[$index]->mission; ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-md btn-outline">Güncelle</button>
                    <a href="<?php echo base_url("vizyonmisyon"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                </form>
            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->
        <?php if($index %2 !== 0){?>
            </div>
        <?php } ?>
    <?php }?>
</div>