<?php $user = get_active_user(); ?>

<aside id="menubar" class="menubar light">
    <div class="app-user">
        <div class="media">
            <div class="media-left">
                <div class="avatar avatar-md avatar-circle">
                    <a href="javascript:void(0)">
                        <img class="img-responsive"
                             src="<?= (!empty($user->img_url)) ? base_url("/uploads/user_v/128x128/".$user->img_url) : base_url("/assets/assets/images/221.jpg") ?>"
                             alt="<?php echo convertToSEO($user->full_name); ?>"/>
                    </a>
                </div><!-- .avatar -->
            </div>
            <div class="media-body">
                <div class="foldable">
                    <h5><a href="javascript:void(0)" class="username"><?php echo $user->full_name; ?></a></h5>
                    <ul>
                        <li class="dropdown">
                            <a href="javascript:void(0)" class="dropdown-toggle usertitle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <small>İşlemler</small>
                                <span class="caret"></span>
                            </a>
                            <ul class="dropdown-menu animated flipInY">
                                <li>
                                    <a class="text-color" href="<?php echo base_url(); ?>">
                                        <span class="m-r-xs"><i class="fa fa-home"></i></span>
                                        <span>Anasayfa</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="text-color" href="<?php echo base_url("users/update_form/$user->id"); ?>">
                                        <span class="m-r-xs"><i class="fa fa-user"></i></span>
                                        <span>Profilim</span>
                                    </a>
                                </li>
                                <li role="separator" class="divider"></li>
                                <li>
                                    <a class="text-color" href="<?php echo base_url("logout"); ?>">
                                        <span class="m-r-xs"><i class="fa fa-power-off"></i></span>
                                        <span>Çıkış</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div><!-- .media-body -->
        </div><!-- .media -->
    </div><!-- .app-user -->

    <div class="menubar-scroll">
        <div class="menubar-scroll-inner">
            <ul class="app-menu">

<!---->
<!--                <li>-->
<!--                    <a href="--><?php //echo base_url();?><!--">-->
<!--                        <i class="menu-icon zmdi zmdi-home zmdi-hc-lg"></i>-->
<!--                        <span class="menu-text">Anasayfa</span>-->
<!--                    </a>-->
<!--                </li>-->

                <li class="<?= (get_active_user()->user_role_id == 1) ? "d-block" : "d-none"; ?>">
                    <a href="<?= base_url("settings"); ?>">
                        <i class="menu-icon zmdi zmdi-settings zmdi-hc-lg"></i>
                        <span class="menu-text">Site Ayarları</span>
                    </a>
                </li>
<!--                <li>-->
<!--                    <a href="--><?php //echo base_url("slides"); ?><!--">-->
<!--                        <i class="menu-icon fa fa-sliders"></i>-->
<!--                        <span class="menu-text">Slayt Yönetimi</span>-->
<!--                    </a>-->
<!--                </li>-->
<!--                <li>-->
<!--                    <a href="--><?php //echo base_url("galleries"); ?><!--">-->
<!--                        <i class="menu-icon fa fa-image"></i>-->
<!--                        <span class="menu-text">Galeri</span>-->
<!--                    </a>-->
<!--                </li>-->
                <li>
                    <a href="javascript:;" class="submenu-toggle">
                        <i class="menu-icon fa fa-shopping-bag"></i>
                        <span class="menu-text">Anasayfa Yönetimi</span>
                        <i class="menu-caret zmdi zmdi-hc-sm zmdi-chevron-right"></i>
                    </a>
                    <ul class="submenu">
                        <li>
                            <a href="<?php echo base_url("slides"); ?>">
                                <span class="menu-text">Slide</span>
                            </a>
                        </li>
                        <li class="<?= (get_active_user()->user_role_id == 1) ? "d-block" : "d-none"; ?>">
                            <a href="<?php echo base_url("reference"); ?>">
                                <span class="menu-text">Referanslar</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="<?php echo base_url("about"); ?>">
                        <i class="menu-icon fa fa-building"></i>
                        <span class="menu-text">Hakkımızda</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("vizyonmisyon"); ?>">
                        <i class="menu-icon fa fa-building"></i>
                        <span class="menu-text">Vizyon Misyon</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("product"); ?>">
                        <i class="menu-icon fa fa-building"></i>
                        <span class="menu-text">Ürünler</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("news"); ?>">
                        <i class="menu-icon fa fa-building"></i>
                        <span class="menu-text">Bizden Haberler</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("service"); ?>">
                        <i class="menu-icon fa fa-building"></i>
                        <span class="menu-text">Hizmetler</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("galleries"); ?>">
                        <i class="menu-icon fa fa-photo"></i>
                        <span class="menu-text">Galeri</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("ctbc"); ?>">
                        <i class="menu-icon fa fa-photo"></i>
                        <span class="menu-text">CTBC</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("settings"); ?>">
                        <i class="menu-icon fa fa-phone-square"></i>
                        <span class="menu-text">İletişim</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url("../"); ?>" target="_blank">
                        <i class="menu-icon fa fa-mouse-pointer"></i>
                        <span class="menu-text">Siteye Git</span>
                    </a>
                </li>

            </ul><!-- .app-menu -->
        </div><!-- .menubar-scroll-inner -->
    </div><!-- .menubar-scroll -->
</aside>
<div class="row">
    <div class="col-md-5 m-t-sm dilMenusu">
        <?php foreach(GetResult("Lang_model", array("isActive" => 1), "id ASC") as $item){ ?>
            <a href="<?= base_url($this->router->fetch_class().'/lang/'.$item->lang); ?>"
               class="btn btn-success btn-<?= ($item->lang == $this->session->userdata("lang")) ? '' : 'outline btn-info'; ?>">
                <?= $item->lang; ?>
            </a>
        <?php }?>
    </div>
</div>