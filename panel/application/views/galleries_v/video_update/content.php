<div class="row">
    <form method="post" action="<?= base_url("galleries/video_upload/$item->id/$item->gallery_type/$item->folder_name"); ?>" enctype="multipart/form-data">
    <div class="col-md-8">
        <div class="widget">
            <div class="widget-body">
                <h4 class="m-b-lg">
                    Video Galeri İçin URL Ekleyin
                </h4>
                    <div class="row">
                        <div class="col-lg-12">
                            <div id="inputFormRow">
                                <div class="input-group mb-3" style="display: flex;margin-bottom: 28px">
                                    <input type="text" name="youtube_url[]" class="form-control m-input" placeholder="Youtube Linki Yapıştır..." autocomplete="off">
                                    <div class="input-group-append" style="margin-left: 10px">
                                        <button id="removeRow" type="button" class="btn btn-danger">Kaldır</button>
                                    </div>
                                </div>
                            </div>

                            <div id="newRow"></div>
                            <button id="addRow" type="button" class="btn btn-success" style="margin-top: 10px">Satır Ekle</button>
                        </div>
                    </div>

            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->
    <div class="col-md-4">
        <div class="widget">
            <div class="widget-body">
                <h4 class="m-b-lg">
                    Kapak Fotoğrafı Ekleyin
                </h4>
                    <div class="row">
                        <div class="col-lg-12">
                            <div id="inputFormRow">
                                <div class="input-group mb-3" style="display: flex">
                                    <input type="file" name="cover_img" class="dropify" data-height="100">
                                </div>
                            </div>
                        </div>
                    </div>
                <button type="submit" class="btn btn-info pull-right" style="margin-top: 10%">Galeriyi Kaydet</button>
            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->
    </form>
    <div class="col-md-12" style="margin-top: 5%">
        <div class="widget">
            <div class="widget-body image_list_container">

                <div class="col-md-12">
                    <h4 class="m-b-lg">
                        <b><?php echo $item->title; ?></b> kaydına ait Dosyalar
                    </h4>
                </div><!-- END column -->
                <?php if(empty($items)) { ?>

                    <div class="alert alert-info text-center">
                        <p>Burada herhangi bir veri bulunmamaktadır.</a></p>
                    </div>

                <?php } else { ?>

                    <table class="table table-bordered table-striped table-hover pictures_list">
                        <thead>
                        <th class="order"><i class="fa fa-reorder"></i></th>
                        <th>#id</th>
                        <th>Youtube Linki</th>
                        <th>Durumu</th>
                        <th>İşlem</th>
                        </thead>
                        <tbody class="sortable" data-url="<?php echo base_url("galleries/fileRankSetter/$gallery_type"); ?>">

                        <?php foreach($items as $item){ ?>

                            <tr id="ord-<?php echo $item->id; ?>">
                                <td class="order"><i class="fa fa-reorder"></i></td>
                                <td class="w50 text-center">#<?php echo $item->id; ?></td>
                                <td><?php echo $item->url; ?></td>
                                <td class="w100 text-center">
                                    <input
                                            data-url="<?php echo base_url("galleries/fileIsActiveSetter/$item->id"); ?>"
                                            class="isActive"
                                            type="checkbox"
                                            data-switchery
                                            data-color="#10c469"
                                        <?php echo ($item->isActive) ? "checked" : ""; ?>
                                    />
                                </td>

                                <td class="w100 text-center">
                                    <button
                                            data-url="<?php echo base_url("galleries/video_delete/$item->id/$item->gallery_id"); ?>"
                                            class="btn btn-sm btn-danger btn-outline remove-btn btn-block">
                                        <i class="fa fa-trash"></i> Sil
                                    </button>
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>
                <?php } ?>

            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->

</div>
