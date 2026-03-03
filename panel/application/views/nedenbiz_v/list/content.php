<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            Neden Biz Listesi
<!--            --><?php //if($this->session->userdata("lang") == "tr"){?>
<!--                <a href="--><?//= base_url("nedenbiz/new_form"); ?><!--" class="btn btn-outline btn-primary btn-xs pull-right"> <i class="fa fa-plus"></i> Yeni Ekle</a>-->
<!--            --><?php //} ?>
        </h4>
    </div><!-- END column -->
    <div class="col-md-12">
        <div class="widget p-lg">

            <?php if(empty($items)) {
                if($this->session->userdata("lang") == "tr"){
                    ?>

                    <div class="alert alert-info text-center">
                        <p>Burada herhangi bir veri bulunmamaktadır.</p>
                        <p>Eklemek için <a href="<?= base_url("nedenbiz/new_form"); ?>">buraya</a> ya da sağ üstte yer alan "Yeni Ekle" butonuna tıklamalısınız... </p>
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
                        <th class="order"><i class="fa fa-reorder"></i></th>
                        <th class="w50">#id</th>
                        <th>Başlık 1</th>
                        <th>Başlık 2</th>
                        <th>Başlık 3</th>
                        <th>Açıklama 1</th>
                        <th>Açıklama 2</th>
                        <th>Açıklama 3</th>
                        <th>Görsel 1</th>
                        <th>Görsel 2</th>
                        <th>Görsel 3</th>
                        <th>Görsel 4</th>
                        <th>Durumu</th>
                        <th>İşlem</th>
                    </thead>
                    <tbody class="sortable" data-url="<?php echo base_url("nedenbiz/rankSetter"); ?>">

                        <?php foreach($items as $item) { ?>

                            <tr id="ord-<?php echo $item->id; ?>">
                                <td class="order"><i class="fa fa-reorder"></i></td>
                                <td class="w50 text-center">#<?php echo $item->id; ?></td>
                                <td><?php echo $item->title1; ?></td>
                                <td><?php echo $item->title2; ?></td>
                                <td><?php echo $item->title3; ?></td>
                                <td><?php echo character_limiter(strip_tags($item->description1), 100); ?></td>
                                <td><?php echo character_limiter(strip_tags($item->description2), 100); ?></td>
                                <td><?php echo character_limiter(strip_tags($item->description3), 100); ?></td>
                                <td class="text-center w100">
                                    <img width="75" src="<?php echo get_picture($viewFolder,$item->img_url1, "128x128"); ?>" alt="" class="img-rounded">
                                </td>
                                <td class="text-center w100">
                                    <img width="75" src="<?php echo get_picture($viewFolder,$item->img_url2, "128x128"); ?>" alt="" class="img-rounded">
                                </td>
                                <td class="text-center w100">
                                    <img width="75" src="<?php echo get_picture($viewFolder,$item->img_url3, "128x128"); ?>" alt="" class="img-rounded">
                                </td>
                                <td class="text-center w100">
                                    <img width="75" src="<?php echo get_picture($viewFolder,$item->img_url4, "128x128"); ?>" alt="" class="img-rounded">
                                </td>
                                <td class="text-center w100">
                                    <input
                                        data-url="<?php echo base_url("nedenbiz/isActiveSetter/$item->id"); ?>"
                                        class="isActive"
                                        type="checkbox"
                                        data-switchery
                                        data-color="#10c469"
                                        <?php echo ($item->isActive) ? "checked" : ""; ?>
                                    />
                                </td>
                                <td class="text-center w200">
<!--                                    <button-->
<!--                                        data-url="--><?php //echo base_url("nedenbiz/delete/$item->id"); ?><!--"-->
<!--                                        class="btn btn-sm btn-danger btn-outline remove-btn">-->
<!--                                        <i class="fa fa-trash"></i> Sil-->
<!--                                    </button>-->
                                    <a href="<?php echo base_url("nedenbiz/update_form/$item->lang_id"); ?>" class="btn btn-sm btn-info btn-outline"><i class="fa fa-pencil-square-o"></i> Düzenle</a>
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            <?php } ?>

        </div><!-- .widget -->
    </div><!-- END column -->
</div>