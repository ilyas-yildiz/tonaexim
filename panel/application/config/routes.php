<?php
defined('BASEPATH') OR exit('No direct script access allowed');


$route['default_controller']                    = 'settings';
$route['404_override']                          = '';
$route['translate_uri_dashes']                  = FALSE;

$route["news/(:num)"]                          = "news/index/$1";

$route["login"]                                 = "userop/login";
$route["logout"]                                = "userop/logout";
$route["sifremi-unuttum"]                       = "userop/forget_password";
$route["reset-password"]                        = "userop/reset_password";
$route["uye-kayit"]                             = "userop/new_member_save";
$route["uye-ol"]                                = "userop/new_form";
$route["settings/lang/(:any)"]                  = "settings/lang/$1";
$route["fb-login"]                              = "userop/fb_login";

$route["last_question"]                         = "question/index";
$route["last_question/(:any)"]                  = "question/index/$1";
$route["last_question/(:any)/(:any)"]           = "question/index/$1/$2";

$route["recently_answered_question"]            = "question/recently_answered_question";
$route["recently_answered_question/(:any)"]     = "question/recently_answered_question/$1";

$route["popular_question"]                      = "question/popular_question";
$route["popular_question/(:any)"]               = "question/popular_question/$1";

$route["unanswered_question"]                   = "question/unanswered_question";
$route["unanswered_question/(:any)"]            = "question/unanswered_question/$1";

$route["pending_question"]                      = "question/pending_question";
$route["pending_question/(:any)"]               = "question/pending_question/$1";
