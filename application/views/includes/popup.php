<?php
$popup = get_popup_service($viewFolder);
if ($popup) {
    $popup_cookie = get_cookie($popup->popup_unique_id);
    if ($popup_cookie != "true") {
        ?>
        <div class="modal fade" id="popup_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="exampleModalLabel"><b class="inline-block"><?= $popup->title; ?></b>
                        </h3>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <?= $popup->description; ?>
                        <?php
                        if ($popup->external_link){?>
                        <a href="<?= $popup->external_link; ?>" target="_blank">
                            <img src="<?= get_picture('popups_v', $popup->img_url, '400x400') ?>" alt="" class="center-block">
                        </a>
                        <?php }else{ ?>
                        <img src="<?= get_picture('popups_v', $popup->img_url, '400x400') ?>" alt="" class="center-block">
                        <?php } ?>
                    </div>
                    <div class="modal-footer">
                        <button style="padding: 6px 12px"
                                type="button"
                                data-popup-id="<?= $popup->popup_unique_id; ?>"
                                data-url="<?= base_url("bir-daha-gosterme"); ?>"
                                data-csrf-key="<?= $this->security->get_csrf_token_name(); ?>"
                                data-csrf-value="<?= $this->security->get_csrf_hash(); ?>"
                                class="btn btn-primary neverShowAgainBtn"
                                data-dismiss="modal">BİR DAHA GÖSTERME
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
    ?>
