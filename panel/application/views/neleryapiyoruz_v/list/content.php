<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            <?= $pageName; ?>

            <?php if($this->session->userdata("lang") == "tr"){?>
            <a href="<?= base_url("neleryapiyoruz/new_form"); ?>" class="btn btn-outline btn-primary btn-xs pull-right"> <i class="fa fa-plus"></i> Yeni Ekle</a>
            <?php } ?>
        </h4>
    </div><!-- END column -->
    <div class="col-md-12">
        <div class="widget p-lg">

            <?php if(empty($items)) {
                if($this->session->userdata("lang") == "tr"){
                    ?>

                    <div class="alert alert-info text-center">
                        <p>Burada herhangi bir veri bulunmamaktadır.</p>
<!--                        <p>Eklemek için <a href="--><?//= base_url("neleryapiyoruz/new_form"); ?><!--">buraya</a> ya da sağ üstte yer alan "Yeni Ekle" butonuna tıklamalısınız... </p>-->
                    </div>

                <?php } else { ?>

                    <div class="alert alert-info text-center">
                        <p>Bu dilde herhangi bir veri bulunmamaktadır.</p>
                        <p>Eklemek için;</p>
                        <p>1- Üstteki dil seçeneklerinden TR'ye basınız. </p>
                        <p>2- Daha önce Türkçe olarak girmiş olduğunuz içeriğin sağında bulunan "Düzenle" butonuna basınız. </p>
                    </div>

                <?php }} else {?>

                <table class="table table-hover table-striped table-bordered content-container">
                    <thead>
                        <th class="w50">#id</th>
                        <th>Başlık</th>
                        <th>Açıklama</th>
                        <th>Tarih</th>
                        <th>Görsel</th>
                        <th>Durumu</th>
                        <th>İşlem</th>
                    </thead>
                    <tbody>

                        <?php foreach($items as $item) { ?>

                            <tr class="<?= ($update_id == $item->id) ? 'updated_class' : ''; ?>">
                                <td class="w50 text-center">#<?= $item->id; ?></td>
                                <td class="fs13 w200"><?= $item->title; ?></td>
                                <td class="fs13"><?= word_limiter(strip_tags($item->description), 10); ?></td>
                                <td class="w100"><?= $item->createdAt; ?></td>
                                <td class="text-center"><img
                                    src="<?= get_picture("neleryapiyoruz_v", @$item->img_url, '128x128'); ?>" width="50">
                                </td>
                                <td class="text-center w100">
                                    <input
                                        data-url="<?= base_url("neleryapiyoruz/isActiveSetter/$item->id"); ?>"
                                        class="isActive"
                                        type="checkbox"
                                        data-switchery
                                        data-color="#10c469"
                                        <?= ($item->isActive == 1) ? "checked" : ""; ?>
                                    />
                                </td>
                                <td class="text-center w200">
                                    <button
                                        data-url="<?= base_url("neleryapiyoruz/delete/$item->id"); ?>"
                                        class="<?= (get_active_user()->user_role_id == 1) ? "" : "d-none"; ?> btn btn-sm btn-danger btn-outline remove-btn">
                                        <i class="fa fa-trash"></i> Sil
                                    </button>
                                    <a href="<?= base_url("neleryapiyoruz/update_form/$item->id/$page"); ?>" class="btn btn-sm btn-info btn-outline"><i class="fa fa-pencil-square-o"></i> Düzenle</a>
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>
                <ul class="pagination">
                    <?= @$links; ?>
                </ul>
            <?php } ?>

        </div><!-- .widget -->
    </div><!-- END column -->
</div>