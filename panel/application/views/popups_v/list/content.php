<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            Popup Listesi
            <?php if($this->session->userdata("lang") == "tr"){?>
            <a href="<?= base_url("popups/new_form"); ?>" class="btn btn-outline btn-primary btn-xs pull-right"> <i class="fa fa-plus"></i> Yeni Ekle</a>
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
                        <p>Eklemek için <a href="<?= base_url("popups/new_form"); ?>">buraya</a> ya da sağ üstte yer alan "Yeni Ekle" butonuna tıklamalısınız... </p>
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
                        <th>Hedef Sayfa</th>
                        <th>Görsel</th>
                        <th>Durumu</th>
                        <th>İşlem</th>
                    </thead>
                    <tbody>

                        <?php foreach($items as $item) { ?>

                            <tr>
                                <td class="w50 text-center">#<?= $item->id; ?></td>
                                <td><?= $item->title; ?></td>
                                <td><?= get_page_list($item->page); ?></td>
                                <td class="text-center"><img
                                    src="<?= base_url('uploads/popups_v/128x128/' . $item->img_url); ?>" width="50">
                                </td>
                                <td class="text-center w100">
                                    <input
                                        data-url="<?= base_url("popups/isActiveSetter/$item->id"); ?>"
                                        class="isActive"
                                        type="checkbox"
                                        data-switchery
                                        data-color="#10c469"
                                        <?= ($item->isActive) ? "checked" : ""; ?>
                                    />
                                </td>
                                <td class="text-center w200">
                                    <button
                                        data-url="<?= base_url("popups/delete/$item->id"); ?>"
                                        class="btn btn-sm btn-danger btn-outline remove-btn">
                                        <i class="fa fa-trash"></i> Sil
                                    </button>
                                    <a href="<?= base_url("popups/update_form/$item->id"); ?>" class="btn btn-sm btn-info btn-outline"><i class="fa fa-pencil-square-o"></i> Düzenle</a>
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            <?php } ?>

        </div><!-- .widget -->
    </div><!-- END column -->
</div>