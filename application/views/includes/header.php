<div class="wpo-site-header wpo-header-style-2">
    <nav class="navigation navbar navbar-expand-lg navbar-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 col-3 d-lg-none dl-block">
                    <div class="mobail-menu">
                        <button type="button" class="navbar-toggler open-btn">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar first-angle"></span>
                            <span class="icon-bar middle-angle"></span>
                            <span class="icon-bar last-angle"></span>
                        </button>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 col-6">
                    <div class="navbar-header">
                        <a class="navbar-brand" href="<?= base_url(""); ?>">
                            <img src="<?= base_url(""); ?>/assets/images/logo1.jpg" alt="Tona Exim Logo" width="150"></a>
                    </div>
                </div>
                <div class="col col-lg-7 col-md-1 col-1">
                    <div id="navbar" class="collapse navbar-collapse navigation-holder">
                        <button class="menu-close"><i class="ti-close"></i></button>
                        <ul class="nav navbar-nav mb-2 mb-lg-0">
                            <li class="menu-item-has-children">
                                <a class="active" href="<?= base_url(""); ?>"><?= $this->lang->line('anasayfa'); ?></a>
                            </li>
                            <li class="menu-item-has-children">
                                <a href="#"><?= $this->lang->line('kurumsal'); ?></a>
                                <ul class="sub-menu">
                                    <li><a href="<?= base_url("hakkimizda"); ?>"><?= $this->lang->line('hakkimizda'); ?></a></li>
                                    <li><a href="<?= base_url("baskanin-mesaji"); ?>"><?= $this->lang->line('baskaninmesaji'); ?></a></li>
                                    <li><a href="<?= base_url("bizden-haberler"); ?>"><?= $this->lang->line('bizdenhaberler'); ?></a></li>
                                    <li><a href="<?= base_url("ortaklarimiz"); ?>"><?= $this->lang->line('ortaklarimiz'); ?></a></li>
                                    <li><a href="<?= base_url("politika-ve-degerlerimiz"); ?>"><?= $this->lang->line('politikavedegerlerimiz'); ?></a></li>
                                    <li><a href="<?= base_url("vizyon-misyon"); ?>"><?= $this->lang->line('vizyonmisyon'); ?></a></li>
                                </ul>
                            </li>
                            <li class="menu-item-has-children">
                                <a href="#"><?= $this->lang->line('urunler'); ?></a>
                                <ul class="sub-menu">
                                    <?php foreach(GetResult("urunler_model", array("isActive" => 1, "parent_id" => NULL, "lang" => $this->session->userdata("flang")), "rank ASC") as $data){ ?>
                                        <li><a href="<?= base_url("urunler/".$data->url); ?>"><?= $data->title; ?></a></li>
                                    <?php }?>

                                </ul>
                            </li>
                            <li class="menu-item-has-children">
                                <a href="#"><?= $this->lang->line('hizmetler'); ?></a>
                                <ul class="sub-menu">
                                    <?php foreach(GetResult("service_model", array("isActive" => 1, "lang" => $this->session->userdata("flang")), "title DESC") as $service){ ?>
                                        <li><a href="<?= base_url("hizmetlerimiz/".$service->url."/".$service->id); ?>"><?= $service->title; ?></a></li>
                                    <?php }?>
                                </ul>
                            </li>
                            <li class="menu-item-has-children">
                                <a href="#"><?= $this->lang->line('iletisim'); ?></a>
                                <ul class="sub-menu">
                                    <li><a href="<?= base_url("iletisim"); ?>"><?= $this->lang->line('eximturkiye'); ?></a></li>
                                    <li><a href="<?= base_url("iletisim-cm"); ?>"><?= $this->lang->line('eximkamerun'); ?></a></li>
                                </ul>
                            </li>
                        </ul>
                    </div><!-- end of nav-collapse -->
                </div>
                <div class="col-lg-3 col-md-2 col-2">
                    <div class="header-right">
                        <div class="asdfgh">
                            <a href="<?= base_url("dil/en"); ?>" class="<?= ($this->session->userdata("flang") == "en") ? "active": ""; ?>">EN</a>
                            <a href="<?= base_url("dil/fr"); ?>" class="<?= ($this->session->userdata("flang") == "fr") ? "active": ""; ?>">FR</a>
                            <a href="<?= base_url("dil/tr"); ?>" class="<?= ($this->session->userdata("flang") == "tr") ? "active": ""; ?>">TR</a>
                        </div>
<!--                        <div class="header-search-form-wrapper">-->
<!--                            <div class="cart-search-contact">-->
<!--                                <button class="search-toggle-btn"><i-->
<!--                                            class="fi flaticon-search"></i></button>-->
<!--                                <div class="header-search-form">-->
<!--                                    <form>-->
<!--                                        <div>-->
<!--                                            <input type="text" class="form-control"-->
<!--                                                   placeholder="--><?//= $this->lang->line('ara'); ?><!--...">-->
<!--                                            <button type="submit"><i-->
<!--                                                        class="fi flaticon-search"></i></button>-->
<!--                                        </div>-->
<!--                                    </form>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->

                    </div>
                </div>
            </div>
        </div><!-- end of container -->
    </nav>
</div>