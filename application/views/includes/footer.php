<div class="upper-contact-area" style="top: -100px">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="contact-grids">

                    <!-- 1. Sütun: İlk Adres (Aynı Kalıyor) -->
                    <div class="grid">
                        <div class="icon">
                            <i class="fi flaticon-location-1"></i>
                        </div>
                        <div class="details">
                            <h5><?= $this->lang->line('turkiyeofisi'); ?>:</h5>
                            <p><?= $this->lang->line('turkiyeadres'); ?></p>
                        </div>
                    </div>

                    <!-- 2. Sütun: Yeni Adres -->
                    <div class="grid">
                        <div class="icon" style="left: 12%;">
                            <i class="fi flaticon-location-1"></i>
                        </div>
                        <div class="details">
                            <h5><?= $this->lang->line('kamerunofisi'); ?></h5>
                            <p><?= $this->lang->line('kamerunadres'); ?></p>
                        </div>
                    </div>

                    <!-- 3. Sütun: Telefon ve E-Posta Alt Alta -->
                    <div class="grid">
                        <div class="contact-info">
                            <div class="icon-text" style="margin-bottom: 20px;">
                                <div class="icon" style="left: 12%;top: 25%">
                                    <i class="fi flaticon-email"></i>
                                </div>
                                <div class="details">
                                    <h5><?= $this->lang->line('eposta'); ?></h5>
                                    <p><a href="mailto:info@tonaexim.com">info@tonaexim.com</a></p>
                                    <p><a href="mailto:ventes@tonaexim.com">ventes@tonaexim.com</a></p>
                                </div>
                            </div>
                            <div class="icon-text">
                                <div class="icon" style="left: 12%;top: 75%">
                                    <i class="fi flaticon-phone-call"></i>
                                </div>
                                <div class="details">
                                    <h5><?= $this->lang->line('telefon'); ?></h5>
                                    <p><a href="tel:+903124891934">+90 312 489 1934</a> (TR)</p>
                                    <p><a href="tel:<?= get_settings()->phone_1; ?>"><?= get_settings()->phone_1; ?></a> (CM)</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="upper-footer">
    <div class="container">
        <div class="row">
            <div class="col col-lg-4 col-md-6 col-12">
                <div class="widget about-widget">
                    <div class="logo widget-title">
                        <img src="<?= base_url(); ?>/assets/images/logo1.jpg" width="70%">
                    </div>
                    <p><?= $this->lang->line('footerhakkimizda'); ?></p>

                </div>
            </div>
            <div class="col col-lg-2 col-md-6 col-12">
                <div class="widget link-widget">
                    <div class="widget-title">
                        <h3>Menu</h3>
                    </div>
                    <ul>
                        <li><a href="javascript:void(0);"><?= $this->lang->line('hakkimizda'); ?></a></li>
                        <li><a href="<?= base_url("iletisim"); ?>"><?= $this->lang->line('iletisim'); ?></a></li>
                        <li><a href="javascript:void(0);"><?= $this->lang->line('urunler'); ?></a></li>
                        <li><a href="javascript:void(0);"><?= $this->lang->line('bizdenhaberler'); ?></a></li>
                    </ul>
                </div>

            </div>
            <div class="col col-lg-3 col-md-6 col-12">
                <div class="widget link-widget service-link-widget">
                    <div class="widget-title">
                        <h3>Diğer Bağlantılar</h3>
                    </div>
                    <ul>
                        <li><a href="<?= base_url("ctbc-kamerun"); ?>"><?= $this->lang->line('medias'); ?></a></li>
                        <li><a href="https://www.ctbccam.org/" target="_blank"><?= $this->lang->line('ctbcwebsite'); ?></a></li>
                    </ul>
                </div>
            </div>
            <div class="col col-lg-3 col-md-6 col-12">
                <div class="widget newsletter-widget">
                    <div class="widget-title">
                        <h3><?= $this->lang->line('sosyalmedya'); ?></h3>
                    </div>
                    <p><?= $this->lang->line('bizitakip'); ?></p>
                    <div class="widget about-widget">
                        <div class="social-icons">
                            <ul>
                                <li><a href="javascript:void(0);"><i class="ti-facebook"></i></a></li>
                                <li><a href="javascript:void(0);"><i class="ti-twitter-alt"></i></a></li>
                                <li><a href="javascript:void(0);"><i class="ti-linkedin"></i></a></li>
                                <li><a href="javascript:void(0);"><i class="ti-pinterest"></i></a></li>
                                <li><a href="javascript:void(0);"><i class="ti-vimeo-alt"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- end container -->

    <div class="vector-1"></div>
    <div class="vector-2"></div>
    <div class="vector-3"></div>
    <div class="vector-4"></div>
</div>
<div class="wpo-lower-footer">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-12  col-12">
                <p class="copyright">Copyright &copy;<span>2025</span>
                    <span class="copyright-icon">|</span> <?= $this->lang->line('tumhaklarisaklidir'); ?>
                </p>
            </div>
            <div class="col-lg-6 col-md-12  col-12">
                <p class="link"><a href="javascript:void(0);"><?= $this->lang->line('hizmetpolitikasi'); ?></a> <span>||</span> <a
                            href="javascript:void(0);"><?= $this->lang->line('gizlilikpolitikasi'); ?></a></p>
            </div>
        </div>
    </div>
</div>

<div class="vector-5"></div>
<div class="vector-6"></div>
<div class="vector-7"></div>
<div class="vector-8"></div>