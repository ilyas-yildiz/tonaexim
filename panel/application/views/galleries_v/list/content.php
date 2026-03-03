<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            Galeri Listesi
            <?php if($this->session->userdata("lang") == "tr"){?>
            <a href="<?php echo base_url("galleries/new_form"); ?>" class="btn btn-outline btn-primary btn-xs pull-right"> <i class="fa fa-plus"></i> Yeni Ekle</a>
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
                <p>Eklemek için <a href="<?= base_url("galleries/new_form"); ?>">buraya</a> ya da sağ üstte yer alan "Yeni Ekle" butonuna tıklamalısınız... </p>
            </div>

            <?php } else { ?>

            <div class="alert alert-info text-center">
                <p>Bu dilde herhangi bir veri bulunmamaktadır.</p>
                <p>Eklemek için;</p>
                <p>1- Üstteki dil seçeneklerinden TR'ye basınız. </p>
                <p>2- Daha sonra Türkçe olarak girmiş olduğunuz içeriğin sağında bulunan "Düzenle" butonuna basınız. </p>
            </div>

            <?php }} else {?>


            <table class="table table-hover table-striped table-bordered content-container">
                    <thead>
                        <th class="order"><i class="fa fa-reorder"></i></th>
                        <th class="w50">#id</th>
                        <th>Galeri Adı</th>
                        <th>Galeri Türü</th>
                        <th>Klasör Adı</th>
                        <th>url</th>
                        <th>Durumu</th>
                        <th>İşlem</th>
                    </thead>
                    <tbody class="sortable" data-url="<?php echo base_url("galleries/rankSetter"); ?>">

                        <?php foreach($items as $item) { ?>

                            <tr id="ord-<?php echo $item->id; ?>">
                                <td class="order"><i class="fa fa-reorder"></i></td>
                                <td class="w50 text-center">#<?php echo $item->id; ?></td>
                                <td class="text-center"><?php echo $item->title; ?></td>
                                <td class="text-center"><?php echo $item->gallery_type; ?></td>
                                <td class="text-center"><?php echo $item->folder_name; ?></td>
                                <td class="text-center"><?php echo $item->url; ?></td>
                                <td class="text-center">
                                    <input
                                        data-url="<?php echo base_url("galleries/isActiveSetter/$item->id"); ?>"
                                        class="isActive"
                                        type="checkbox"
                                        data-switchery
                                        data-color="#10c469"
                                        <?php echo ($item->isActive) ? "checked" : ""; ?>
                                    />
                                </td>
                                <td class="text-center">
                                    <button
                                        data-url="<?php echo base_url("galleries/delete/$item->id"); ?>"
                                        class="btn btn-sm btn-danger btn-outline remove-btn">
                                        <i class="fa fa-trash"></i> Sil
                                    </button>
                                    <?php
                                    if($item->gallery_type == "image"){

                                    }
                                    ?>
                                    <a href="<?php echo base_url("galleries/update_form/$item->lang_id"); ?>" class="btn btn-sm btn-info btn-outline"><i class="fa fa-pencil-square-o"></i> Düzenle</a>
                                    <?php if($item->gallery_type == "image"){
                                        $button_icon = "fa-image";
                                        $button_url = "galleries/upload_form/$item->id";
                                        ?>
                                        <a href="<?php echo base_url($button_url); ?>" class="btn btn-sm btn-dark btn-outline"><i class="fa <?php echo $button_icon; ?>"></i> Galeriye gözat</a>
                                    <?php }else{
                                        $button_icon = "fa-play";
                                        $button_url = "galleries/video_form/$item->id";
                                        ?>
                                        <a href="<?php echo base_url($button_url); ?>" class="btn btn-sm btn-dark btn-outline"><i class="fa <?php echo $button_icon; ?>"></i> Galeriye gözat</a>
                                    <?php } ?>
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            <?php } ?>

        </div><!-- .widget -->
    </div><!-- END column -->
</div>