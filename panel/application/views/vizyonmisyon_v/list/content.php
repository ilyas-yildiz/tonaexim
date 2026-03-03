<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            <?= $pageName; ?>
        </h4>
    </div><!-- END column -->
    <div class="col-md-12">
        <div class="widget p-lg">

            <?php if(empty($items)) {
                if($this->session->userdata("lang") == "tr"){
                    ?>

                    <div class="alert alert-info text-center">
                        <p>Burada herhangi bir veri bulunmamaktadır.</p>
<!--                        <p>Eklemek için <a href="--><?//= base_url("vizyonmisyon/new_form"); ?><!--">buraya</a> ya da sağ üstte yer alan "Yeni Ekle" butonuna tıklamalısınız... </p>-->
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
                        <th>Vizyon</th>
                        <th>Misyon</th>
                        <th>Tarih</th>
                        <th>İşlem</th>
                    </thead>
                    <tbody>

                        <?php foreach($items as $item) { ?>

                            <tr class="<?= ($update_id == $item->id) ? 'updated_class' : ''; ?>">
                                <td class="w50 text-center">#<?= $item->id; ?></td>
                                <td class="fs13 w200"><?= word_limiter(strip_tags($item->vision), 10); ?></td>
                                <td class="fs13"><?= word_limiter(strip_tags($item->mission), 10); ?></td>
                                <td class="w100"><?= $item->createdAt; ?></td>
                                <td class="text-center w200">
                                    <button
                                        data-url="<?= base_url("vizyonmisyon/delete/$item->id"); ?>"
                                        class="<?= (get_active_user()->user_role_id == 1) ? "" : "d-none"; ?> btn btn-sm btn-danger btn-outline remove-btn">
                                        <i class="fa fa-trash"></i> Sil
                                    </button>
                                    <a href="<?= base_url("vizyonmisyon/update_form/$item->id/$page"); ?>" class="btn btn-sm btn-info btn-outline"><i class="fa fa-pencil-square-o"></i> Düzenle</a>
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