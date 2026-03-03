<section class="wpo-page-title wpo-contacts">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="wpo-breadcumb-wrap">
                    <h2><?= $this->lang->line('iletisimkamerun'); ?></h2>
                    <ol class="wpo-breadcumb-wrap">
                        <li><a href="<?= base_url(); ?>"><?= $this->lang->line('anasayfa'); ?></a></li>
                        <li><?= $this->lang->line('iletisimkamerun'); ?></li>
                    </ol>
                </div>
            </div>
        </div> <!-- end row -->
    </div> <!-- end container -->
    <div class="vector-1"></div>
    <div class="vector-2"></div>
    <div class="vector-3"></div>
    <div class="vector-4"></div>
    <div class="vector-5"></div>
    <div class="vector-6"></div>
    <div class="vector-7"></div>
    <div class="vector-8"></div>
</section>
<!-- end page-title -->
<!--  start wpo-contact-map -->
<section class="wpo-contact-map-section pt-120">
    <div class="container-fluid">
        <h2 class="hidden">Contact map</h2>
        <div class="wpo-contact-map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3980.114136184914!2d9.826811774975166!3d3.9969493959767783!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zM8KwNTknNDkuMCJOIDnCsDQ5JzQ1LjgiRQ!5e0!3m2!1str!2str!4v1740471489760!5m2!1str!2str" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>
<!-- end wpo-contact-map -->
<!-- start wpo-contact-pg-section -->
<section class="wpo-contact-pg-section section-padding pt-0">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="wpo-contact-form-area">
                    <div class="wpo-contact-title">
                        <h2><?= $this->lang->line('iletisimformu'); ?></h2>
                        <p><?= $this->lang->line('herhangibirsoru'); ?></p>
                    </div>
                    <form method="post" class="contact-validation-active" id="contact-form-main">
                        <div>
                            <input type="text" class="form-control" name="name" id="name"
                                   placeholder="<?= $this->lang->line('adsoyad'); ?>">
                        </div>
                        <div>
                            <input type="email" class="form-control" name="email" id="email"
                                   placeholder="<?= $this->lang->line('eposta'); ?>">
                        </div>
                        <div>
                            <input type="text" class="form-control" name="phone" id="phone"
                                   placeholder="<?= $this->lang->line('gsm'); ?>">
                        </div>
                        <div>
                            <select name="subject" class="form-control">
                                <option disabled="disabled" selected><?= $this->lang->line('konu'); ?></option>
                                <option><?= $this->lang->line('karayolutasimaciligi'); ?></option>
                                <option><?= $this->lang->line('okyanustasimaciligi'); ?></option>
                                <option><?= $this->lang->line('havatasimaciliği'); ?></option>
                                <option><?= $this->lang->line('trenyuktasimaciligi'); ?></option>
                            </select>
                        </div>
                        <div class="fullwidth">
                                    <textarea class="form-control" name="note" id="note"
                                              placeholder="<?= $this->lang->line('mesaj'); ?>"></textarea>
                        </div>
                        <div class="submit-area">
                            <button type="submit" class="theme-btn"><?= $this->lang->line('gonder'); ?></button>
                            <div id="loader">
                                <i class="ti-reload"></i>
                            </div>
                        </div>
                        <div class="clearfix error-handling-messages">
                            <div id="success"><?= $this->lang->line('tesekkurlermesajiniz'); ?></div>
                            <div id="error"><?= $this->lang->line('epostagonderilirken'); ?></div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col col-lg-4">
                <div class="office-info">
                    <div class="office-info-item">
                        <div class="office-info-icon">
                            <div class="icon">
                                <i class="fi flaticon-phone-call"></i>
                            </div>
                        </div>
                        <div class="office-info-text">
                            <h2><?= $this->lang->line('telefon'); ?></h2>
                            <p><a href="tel:+237672771971">+237 672771971</a> (CM)</p>
                        </div>
                    </div>
                    <div class="office-info-item">
                        <div class="office-info-icon">
                            <div class="icon">
                                <i class="fi flaticon-email-3"></i>
                            </div>
                        </div>
                        <div class="office-info-text">
                            <h2><?= $this->lang->line('eposta'); ?></h2>
                            <p><a href="mailto:info@tonaexim.com">info@tonaexim.com</a></p>
                            <p><a href="mailto:ventes@tonaexim.com">ventes@tonaexim.com</a></p>
                        </div>
                    </div>
                    <div class="office-info-item">
                        <div class="office-info-icon">
                            <div class="icon">
                                <i class="fi flaticon-clock"></i>
                            </div>
                        </div>
                        <div class="office-info-text">
                            <h2><?= $this->lang->line('calismasaatleri'); ?></h2>
                            <p>09:00 - 18:00</p>
                        </div>
                    </div>
                    <div class="office-info-item">
                        <div class="office-info-icon">
                            <div class="icon">
                                <i class="fi flaticon-location-1"></i>
                            </div>
                        </div>
                        <div class="office-info-text">
                            <h2><?= $this->lang->line('merkez'); ?></h2>
                            <p>Douala, CAMEROON</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- end container -->
</section>
<!-- end wpo-contact-pg-section -->

<!-- start subscribe-section -->
