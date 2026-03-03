<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            <b>Ayarlar </b> kaydını düzenliyorsunuz
        </h4>
    </div><!-- END column -->
    <?php foreach ($db_langs as $index => $db_lang) { //db'de kaç aktif lang varsa o kadar bu formdan getirecek.
        $ilk_id = @$items[0]->id; //bu sabit. döngünün dışına da alınabilir. update butonuna basılan dile ait içeriğin kendisi.
        $id     = (empty($items[$index]->id)) ? 0 : $items[$index]->id; //burada eğer dile ait bir içerik yoksa ve şimdi girilecekse id değeri boş geliyor haliyle. o yüzden boş ise 0 diyelim. controllerda çekerken de 0 ise yeni dile ait içerik girildiğini anlarız.
        ?>
        <div class="col-md-12">
            <div class="widget">
                <div class="widget-body">
                    DİL:
                    <p style="padding-bottom: 10px;font-weight: bold;text-transform: uppercase;display: inline-block"><?= $db_lang->lang; ?></p>
                    <form action="<?= base_url("settings/update/$ilk_id/$id/$db_lang->lang/$index"); ?>" method="post"
                          enctype="multipart/form-data">
                        <div class="widget">
                            <div class="m-b-lg nav-tabs-horizontal">
                                <!-- tabs list -->
                                <ul class="nav nav-tabs" role="tablist">
                                    <li role="presentation" class="active">
                                        <a href="#tab-1<?= $db_lang->lang; ?>" aria-controls="tab-1<?= $db_lang->lang; ?>" role="tab" data-toggle="tab">Site Bilgileri</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#tab-2<?= $db_lang->lang; ?>" aria-controls="tab-2<?= $db_lang->lang; ?>" role="tab" data-toggle="tab">Adres Bilgisi</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#tab-3<?= $db_lang->lang; ?>" aria-controls="tab-3<?= $db_lang->lang; ?>" role="tab" data-toggle="tab">Sosyal Medya</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#tab-4<?= $db_lang->lang; ?>" aria-controls="tab-4<?= $db_lang->lang; ?>" role="tab" data-toggle="tab">Logo</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#tab-5<?= $db_lang->lang; ?>" aria-controls="tab-5<?= $db_lang->lang; ?>" role="tab" data-toggle="tab">Google Maps</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#tab-6<?= $db_lang->lang; ?>" aria-controls="tab-6<?= $db_lang->lang; ?>" role="tab" data-toggle="tab">Yol Tarifi</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#tab-7<?= $db_lang->lang; ?>" aria-controls="tab-7<?= $db_lang->lang; ?>" role="tab" data-toggle="tab">Keywords</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#tab-8<?= $db_lang->lang; ?>" aria-controls="tab-8<?= $db_lang->lang; ?>" role="tab" data-toggle="tab">Site Description</a>
                                    </li>
                                </ul><!-- .nav-tabs -->

                                <!-- Tab panes -->
                                <div class="tab-content p-md">
                                    <div role="tabpanel" class="tab-pane in active fade" id="tab-1<?= $db_lang->lang; ?>">

                                        <div class="row">

                                            <div class="form-group col-md-8">
                                                <label>Şirket Adı</label>
                                                <input class="form-control" placeholder="Şirketin ya da Sitenizin adı"
                                                       name="company_name"
                                                       value="<?php echo isset($form_error[$index]) ? set_value("company_name") : @$items[$index]->company_name; ?>">
                                                <?php if (isset($form_error[$index])) { ?>
                                                    <small
                                                            class="pull-right input-form-error"> <?php echo form_error("company_name"); ?></small>
                                                <?php } ?>
                                            </div>


                                        </div>

                                        <div class="row">

                                            <div class="form-group col-md-4">
                                                <label>Telefon 1</label>
                                                <input class="form-control" placeholder="Telefon numaranız"
                                                       name="phone_1"
                                                       value="<?php echo isset($form_error[$index]) ? set_value("phone_1") : @$items[$index]->phone_1; ?>">
                                                <?php if (isset($form_error[$index])) { ?>
                                                    <small
                                                            class="pull-right input-form-error"> <?php echo form_error("phone_1"); ?></small>
                                                <?php } ?>
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label>Telefon 2</label>
                                                <input class="form-control"
                                                       placeholder="Diğer telefon numaranız (opsiyonel)"
                                                       name="phone_2"
                                                       value="<?php echo isset($form_error[$index]) ? set_value("phone_2") : @$items[$index]->phone_2; ?>">
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="form-group col-md-4">
                                                <label>Fax 1</label>
                                                <input class="form-control" placeholder="Fax numaranız"
                                                       name="fax_1"
                                                       value="<?php echo isset($form_error[$index]) ? set_value("fax_1") : @$items[$index]->fax_1; ?>">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label>Fax 2</label>
                                                <input class="form-control"
                                                       placeholder="Diğer fax numaranız (opsiyonel)"
                                                       name="fax_2"
                                                       value="<?php echo isset($form_error[$index]) ? set_value("fax_2") : @$items[$index]->fax_2; ?>">
                                            </div>
                                        </div>

                                    </div>           <!-- .site-info  -->
                                    <div role="tabpanel" class="tab-pane fade" id="tab-2<?= $db_lang->lang; ?>">

                                        <div class="row">

                                            <div class="form-group col-md-12">
                                                <label>Adres Bilgisi</label>
                                                <textarea name="address" class="m-0 editor" id="address-<?= $index; ?>"
                                                          rows="10" cols="80">
                                        <?php echo isset($form_error[$index]) ? set_value("address") : @$items[$index]->address; ?>
                                    </textarea>
                                            </div>

                                        </div>

                                    </div>                     <!-- .address  -->
                                    <div role="tabpanel" class="tab-pane fade" id="tab-3<?= $db_lang->lang; ?>">
                                        <div class="row">

                                            <div class="form-group col-md-8">
                                                <label>E-posta Adresiniz</label>
                                                <input class="form-control" placeholder="Şirketinize ait e-posta adresi"
                                                       name="email"
                                                       value="<?php echo isset($form_error[$index]) ? set_value("email") : @$items[$index]->email; ?>">
                                                <?php if (isset($form_error[$index])) { ?>
                                                    <small
                                                            class="pull-right input-form-error"> <?php echo form_error("email"); ?></small>
                                                <?php } ?>
                                            </div>

                                        </div>

                                        <div class="row">

                                            <div class="form-group col-md-4">
                                                <label>Facebook</label>
                                                <input class="form-control" placeholder="Facebook Adresiniz"
                                                       name="facebook"
                                                       value="<?php echo isset($form_error[$index]) ? set_value("facebook") : @$items[$index]->facebook; ?>">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label>Twitter</label>
                                                <input class="form-control" placeholder="Twitter Adresiniz"
                                                       name="twitter"
                                                       value="<?php echo isset($form_error[$index]) ? set_value("twitter") : @$items[$index]->twitter; ?>">
                                            </div>

                                        </div>

                                        <div class="row">

                                            <div class="form-group col-md-4">
                                                <label>Instagram</label>
                                                <input class="form-control" placeholder="Instagram Adresiniz"
                                                       name="instagram"
                                                       value="<?php echo isset($form_error[$index]) ? set_value("instagram") : @$items[$index]->instagram; ?>">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label>Linkedin</label>
                                                <input class="form-control" placeholder="Linkedin Adresiniz"
                                                       name="linkedin"
                                                       value="<?php echo isset($form_error[$index]) ? set_value("linkedin") : @$items[$index]->linkedin; ?>">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label>Youtube</label>
                                                <input class="form-control" placeholder="Youtube Adresiniz"
                                                       name="youtube"
                                                       value="<?php echo isset($form_error[$index]) ? set_value("youtube") : @$items[$index]->youtube; ?>">
                                            </div>


                                        </div>


                                    </div>                     <!-- .social-media  -->
                                    <div role="tabpanel" class="tab-pane fade" id="tab-4<?= $db_lang->lang; ?>">

                                        <div class="row">

                                            <div class="col-md-2">
                                                <img
                                                        src="<?php echo get_picture($viewFolder, @$items[$index]->logo, "150x35"); ?>"
                                                        alt="<?php echo @$items[$index]->company_name; ?>"
                                                        class="img-responsive"
                                                        style="margin: 0px auto"
                                                >
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>Masaüstü Logo Seçimi</label>
                                                <input type="file" name="logo" class="form-control">
                                            </div>

                                        </div>

                                        <div class="row">

                                            <div class="col-md-2">
                                                <img
                                                        src="<?php echo get_picture($viewFolder, @$items[$index]->mobile_logo, "300x70"); ?>"
                                                        alt="<?php echo @$items[$index]->company_name; ?>"
                                                        class="img-responsive"
                                                        style="margin: 0px auto"
                                                >
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>Mobil Logo Seçimi</label>
                                                <input type="file" name="mobile_logo" class="form-control">
                                            </div>

                                        </div>

                                        <div class="row">

                                            <div class="col-md-2">
                                                <img
                                                        src="<?php echo get_picture($viewFolder, @$items[$index]->favicon, "32x32"); ?>"
                                                        alt="<?php echo @$items[$index]->company_name; ?>"
                                                        class="img-responsive"
                                                        style="margin: 0px auto"
                                                >
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>Favicon Seçimi</label>
                                                <input type="file" name="favicon" class="form-control">
                                            </div>

                                        </div>

                                    </div>                     <!-- .logo  -->
                                    <div role="tabpanel" class="tab-pane fade" id="tab-5<?= $db_lang->lang; ?>">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label>Google Maps</label>
                                                <textarea name="maps" class="m-0 editor" id="maps-<?= $index; ?>"
                                                          rows="10" cols="80">
                                        <?php echo isset($form_error[$index]) ? set_value("maps") : @$items[$index]->maps; ?>
                                    </textarea>
                                            </div>
                                        </div>
                                    </div>       <!-- .maps  -->
                                    <div role="tabpanel" class="tab-pane fade" id="tab-6<?= $db_lang->lang; ?>">

                                        <div class="row">

                                            <div class="form-group col-md-12">
                                                <label>Yol Tarifi</label>
                                                <textarea name="yoltarifi" class="m-0 editor"
                                                          id="yoltarifi-<?= $index; ?>" rows="10" cols="80">
                                            <?php echo isset($form_error[$index]) ? set_value("yoltarifi") : @$items[$index]->yoltarifi; ?>
                                    </textarea>
                                            </div>

                                        </div>

                                    </div>       <!-- .yol tarifi  -->
                                    <div role="tabpanel" class="tab-pane fade" id="tab-7<?= $db_lang->lang; ?>">

                                        <div class="row">

                                            <div class="form-group col-md-12">
                                                <label>Anahtar Kelimeler (Aralara virgül koyunuz)</label>
                                                <textarea name="keywords" class="m-0 editor"
                                                          id="keywords-<?= $index; ?>" rows="10" cols="80">
                                            <?php echo isset($form_error[$index]) ? set_value("keywords") : @$items[$index]->keywords; ?>
                                    </textarea>
                                            </div>

                                        </div>

                                    </div>       <!-- .keywords  -->
                                    <div role="tabpanel" class="tab-pane fade" id="tab-8<?= $db_lang->lang; ?>">

                                        <div class="row">

                                            <div class="form-group col-md-12">
                                                <label>Site Description</label>
                                                <textarea name="site_description" class="m-0 editor"
                                                          id="site_description-<?= $index; ?>"
                                                          rows="10" cols="80">
                                        <?php echo isset($form_error[$index]) ? set_value("site_description") : @$items[$index]->site_description; ?>
                                    </textarea>
                                            </div>

                                        </div>

                                    </div>                     <!-- .site-description  -->
                                </div><!-- .tab-content  -->
                            </div><!-- .nav-tabs-horizontal -->
                        </div><!-- .widget -->

                        <div class="widget">
                            <div class="widget-body">
                                <button type="submit" class="btn btn-primary btn-md">Güncelle</button>
                                <a href="<?php echo base_url("settings"); ?>" class="btn btn-md btn-danger">İptal</a>
                            </div>
                        </div>

                    </form>
                </div><!-- END column -->
            </div><!-- END column -->
        </div><!-- END column -->

    <?php } ?>

</div>