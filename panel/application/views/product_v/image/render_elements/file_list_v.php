<?php if(empty($items)) { ?>

    <div class="alert alert-info text-center">
        <p>Burada herhangi bir resim bulunmamaktadır.</a></p>
    </div>

<?php } else { ?>

    <table class="table table-bordered table-striped table-hover pictures_list">
        <thead>
        <th class="order"><i class="fa fa-reorder"></i></th>
        <th>#id</th>
        <th>Görsel</th>
        <th>Dosya Yolu/Adı</th>
        <th>Durumu</th>
        <th>İşlem</th>
        </thead>
        <tbody class="sortable" data-url="<?php echo base_url("product/fileRankSetter/image"); ?>">

        <?php foreach($items as $item){ ?>

            <tr id="ord-<?php echo $item->id; ?>">
                <td class="order"><i class="fa fa-reorder"></i></td>
                <td class="w50 text-center">#<?php echo $item->id; ?></td>
                <td class="w100 text-center">
                        <img
                                width="100"
                                src="<?php echo get_picture("product_v/images/$folder_name",$item->url,"128x128") ?>"
                                alt="<?php echo $item->url; ?>"
                                class="img-responsive">

                </td>
                <td><?php echo $item->title; ?></td>
                <td class="w100 text-center">
                    <input
                        data-url="<?php echo base_url("product/fileIsActiveSetter/$item->id/image"); ?>"
                        class="isActive"
                        type="checkbox"
                        data-switchery
                        data-color="#10c469"
                        <?php echo ($item->isActive) ? "checked" : ""; ?>
                    />
                </td>

                <td class="w100 text-center">
                    <a href="<?php echo base_url("product/images_update_form/$item->id"); ?>" class="btn btn-sm btn-info btn-outline"><i class="fa fa-pencil-square-o"></i> Düzenle</a>
                    <button
                        data-url="<?php echo base_url("product/fileDelete/$item->id/$item->gallery_id/image"); ?>"
                        class="btn btn-sm btn-danger btn-outline remove-btn btn-block">
                        <i class="fa fa-trash"></i> Sil
                    </button>
                </td>
            </tr>

        <?php } ?>

        </tbody>

    </table>
<?php } ?>