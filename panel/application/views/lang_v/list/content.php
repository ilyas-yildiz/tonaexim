<div class="row">
    <div class="col-md-5" style="margin-bottom: 10px">
            <form action="<?= base_url("lang"); ?>" method="get">
                <input type="text" name="q" class="form-control" placeholder="Dil ya da id no'yu yazıp arayabilirsiniz..." style="width:91%;display: inline-block">
                <button type="submit" class="btn btn-dark" style="display: inline-block">Ara</button>
            </form>
    </div>
    <div class="col-md-1" style="margin-bottom: 10px">
        <a href="<?= base_url("lang"); ?>" class="btn btn-outline btn-dark">Listenin Tamamı</a>
    </div>
    <div class="col-md-6">
        <a href="<?php echo base_url("Lang/new_form"); ?>" class="btn btn-outline btn-primary btn-xs pull-right"> <i class="fa fa-plus"></i> Yeni Ekle</a>
    </div><!-- END column -->

    <div class="col-md-12">
        <div class="widget p-lg">
            <?php if(empty($items)) { ?>

                <div class="alert alert-info text-center">
                    <p>Burada herhangi bir veri bulunmamaktadır. Eklemek için lütfen <a href="<?php echo base_url("Lang/new_form"); ?>">tıklayınız</a></p>
                </div>

            <?php } else { ?>

                <table class="table table-hover table-striped table-bordered content-container m-b-lg">
                    <thead>
                        <th class="w50">#id</th>
                        <th>Dil</th>
                        <th>Durumu</th>
                        <th>İşlem</th>
                    </thead>
                    <tbody>

                        <?php foreach($items as $item) { ?>

                            <tr>
                                <td class="w50 text-center" style="<?= ($item->id == $this->session->userdata("updated_id")) ? 'background: #10c469' : '' ?>">#<?= $item->id ?></td>
                                <td><?php echo $item->lang; ?></td>
                                <td class="text-center w100">
                                    <input
                                        data-url="<?php echo base_url("Lang/isActiveSetter/$item->id"); ?>"
                                        class="isActive"
                                        type="checkbox"
                                        data-switchery
                                        data-color="#10c469"
                                        <?php echo ($item->isActive) ? "checked" : ""; ?>
                                    />
                                </td>
                                <td class="text-center w200">
                                    <button
                                        data-url="<?php echo base_url("Lang/delete/$item->id/$pg"); ?>"
                                        class="btn btn-sm btn-danger btn-outline remove-btn">
                                        <i class="fa fa-trash"></i> Sil
                                    </button>
                                    <a href="<?php echo base_url("Lang/update_form/$item->id/$pg"); ?>" class="btn btn-sm btn-info btn-outline"><i class="fa fa-pencil-square-o"></i> Düzenle</a>
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>
                </table>
                <ul>
                    <?= @$links; ?>
                </ul>

            <?php } ?>

        </div><!-- .widget -->
    </div><!-- END column -->
</div>




