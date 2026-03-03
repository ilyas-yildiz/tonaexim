<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//default routelar
$route['default_controller']          = 'Home_control';
$route['404_override']                = 'Error_control/ci404';
$route['translate_uri_dashes']        = FALSE;

//search//
$route['ara/(:any)/(:any)']           = 'SapControl/loadRecord/$1/$2';
$route['ara/(:any)']                  = 'SapControl/loadRecord/$1';
$route['ara']                         = 'SapControl/loadRecord';
$route['search_terms']                = 'Home_control/allDatas'; //burası autocomplete aramasıyla ilgili. Yukarıdaki 3lüden farklı.

//üye işlemleri//
$route["login"]                       = "userop/login";
$route["form-send"]                   = "userop/do_login";
$route["logout"]                      = "userop/logout";
$route["sifremi-unuttum"]             = "userop/forget_password";
$route["reset-password"]              = "userop/reset_password";
$route["uye-kayit"]                   = "userop/new_member_save";
$route["uye-ol"]                      = "userop/new_form";
$route["uye-guncelleme/(:any)"]       = "userop/user_profile_update/$1";

//diğer//
$route['sitemap\.xml']                = 'Sitemap/index';
$route['dil/(:any)']                  = 'Home_control/dil/$1';
$route['bir-daha-gosterme']           = 'Home_control/popup_never_show_again';

//önyüz//
$route['urunler/(:any)']                        = 'Urunler_control/details/$1';
$route['urundetay/(:any)']                      = 'Urunler_control/detay/$1';
$route['iletisim']                              = 'Contact_control/index';
$route['iletisim-cm']                           = 'Contact_control/kamerun';
$route['iletisim-formu']                        = 'Contact_control/iletisim_formu';
$route['hakkimizda']                            = 'About_control/index';
$route['baskanin-mesaji']                       = 'Baskaninmesaji_control/index';
$route['bizden-haberler']                       = 'News_control/index';
$route['bizden-haberler/(:any)/(:any)']         = 'News_control/details/$1/$2';
$route['ortaklarimiz']                          = 'Reference_control/index';
$route['politika-ve-degerlerimiz']              = 'Politika_control/index';
$route['hizmetlerimiz/(:any)']                  = 'Service_control/index/$1';
$route['hizmetlerimiz/(:any)/(:any)']           = 'Service_control/index/$1/$2';
$route['vizyon-misyon']                         = 'Vizyon_control/index';
$route['ctbc-kamerun']                          = 'Ctbc_control/index';








