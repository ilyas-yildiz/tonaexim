<?php
//default helperlar
function date_explode($date)
{
    $new_date = explode(' ', $date);
    $new_date2 = explode('-', $new_date[0]);
    $ingilizce = array(
        '01',
        '02',
        '03',
        '04',
        '05',
        '06',
        '07',
        '08',
        '09',
        '10',
        '11',
        '12',
    );

    $turkce = array(
        'Ocak',
        'Şubat',
        'Mart',
        'Nisan',
        'Mayıs',
        'Haziran',
        'Temmuz',
        'Ağustos',
        'Eylül',
        'Ekim',
        'Kasım',
        'Aralık',
    );

    $tarih = str_replace($ingilizce, $turkce, $new_date2[1]); //nisan
    $output = $new_date2[2] . ' ' . $tarih . ' ' . $new_date2[0];
    return $output;

}
function tarih($tarih)
{
    if (!empty($tarih)) {
        $parcala = explode("-", $tarih);
        return $parcala[2] . "-" . $parcala[1] . "-" . $parcala[0];
    }
}
function dttarih($tarih)
{
    if ($tarih != "0000-00-00") {
        if (!empty($tarih)) {
            $tarih = substr($tarih, 0, 10);
            $parcala = explode("-", $tarih);
            echo $parcala[2] . "-" . $parcala[1] . "-" . $parcala[0];
        }
    }
}
function convertToSEO($text)
{
    $turkce = array("ç", "Ç", "ğ", "Ğ", "ü", "Ü", "ö", "Ö", "ı", "İ", "ş", "Ş", ".", ",", "!", "'", "\"", "/", " ", "?", "*", "_", "|", "=", "(", ")", "[", "]", "{", "}", ":", "%", "&");
    $convert = array("c", "c", "g", "g", "u", "u", "o", "o", "i", "i", "s", "s", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-");
    $text = strtolower(str_replace($turkce, $convert, $text));
    $text = preg_replace('/[^a-z0-9\-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}
function get_random(){//alfanumerik 4 haneli rastgele değer üretir.
    $ci =& get_instance();
    $ci->load->helper('string');
    return random_string('alnum', 4);
}
function get_active_user(){
    $t = &get_instance();
    $user = $t->session->userdata("user");
    if($user)
        return $user;
    else
        return false;
}
function get_settings(){

    $t = &get_instance();

    $settings = $t->session->userdata("settings");
    if(empty($settings)){

    $t->load->model("settings_model");

    $settings = $t->settings_model->get();

    $t->session->set_userdata("settings", $settings);
    }

    return $settings;
}
function get_settings_corporate(){

    $t = &get_instance();
    $t->load->model("corporate_model");
    $settings = $t->session->userdata("corporate");
    if(empty($settings)){
        $settings = $t->corporate_model->get(
        array(
            "lang" => $t->session->userdata("flang")
        )
    );

        $t->session->set_userdata("corporate", $settings);
    }elseif($t->session->userdata("flang") !== $settings->lang){
        $settings = $t->corporate_model->get(
            array(
                "lang" => $t->session->userdata("flang")
            )
        );
    }

    return $settings;
}
function getUsername($pKullanici){
    $ci =& get_instance();
    $ci->load->model("User_model");
    $items = $ci->User_model->get(
        array(
            "id" => $pKullanici
        )
    );
    return $items->full_name;
}
function langConvertToSEO($text){
    $t =& get_instance();
    return convertToSEO($t->lang->line($text));
}
function upload_picture($file, $uploadPath, $width, $height, $name)
{
    $t = &get_instance();
    $t->load->library("simpleimagelib");
    if (!empty($width) && !empty($height)) {
        if (!is_dir("{$uploadPath}/{$width}x{$height}")) {
            mkdir("{$uploadPath}/{$width}x{$height}");
        }
        $upload_error = false;
        try {
            $simpleImage = $t->simpleimagelib->get_simple_image_instance();
            $simpleImage
                ->fromFile($file)
                ->thumbnail($width, $height, 'center')
                ->toFile("{$uploadPath}/{$width}x{$height}/$name", null, 100);
        } catch (Exception $err) {
            $error        = $err->getMessage();
            $upload_error = true;
        }
        if ($upload_error) {
            echo $error;
        } else {
            return true;
        }
    } else {
        if(!is_dir("{$uploadPath}/resize_images")){
            mkdir("{$uploadPath}/resize_images");
        }
        $upload_error = false;
        try {
            $simpleImage = $t->simpleimagelib->get_simple_image_instance();
            $simpleImage
                ->fromFile($file)
                ->resize($width, $height)
                ->toFile("{$uploadPath}/resize_images/$name", null, 100);
        } catch(Exception $err) {
            $error =  $err->getMessage();
            $upload_error = true;
        }
        if($upload_error){
            echo $error;
        } else {
            return true;
        }
    }
}
function get_picture($path = "", $picture = "", $resolution = "128x128"){
    if($picture != ""){
        if(file_exists(FCPATH . "panel/uploads/$path/$resolution/$picture")){
            $picture = base_url("panel/uploads/$path/$resolution/$picture");
        } else {
            $picture = base_url("assets/images/logo/default_image.jpg");
        }
    } else {
        $picture = base_url("assets/images/logo/default_image.jpg");
    }
    return $picture;
}
function get_picture_resize($path = "", $picture = ""){
    if($picture != ""){
        if(file_exists(FCPATH . "uploads/$path/$picture")){
            $picture = base_url("uploads/$path/$picture");
        } else {
            $picture = "";
        }
    } else {
        $picture = "";
    }
    return $picture;
}
function DrawPrevUrl(){
    $url = @$_SERVER['HTTP_REFERER'];
    return $url;
} //bir önceki sayfanın urlsini veriyor.
function breadCrumb($datas){
                $firsttag = '<ol class="breadcrumb">';
                $secondtag = "";
                $limit = count($datas)/2;
                for ($i=0;$i<$limit;$i++){
                 $homeicon = ($i==0) ? '<i class="fa fa-home"></i>' : "";
                 if($i==$limit-1){
                     $secondtag .= '<li class="active">'. $datas['title_'.$i] .'</li>';
                 }else {
                     $secondtag .= '<li><a href="' . $datas['url_' . $i] . '">' . $homeicon . $datas['title_' . $i] . '</a></li>';
                 }
                }
                $thirdtag = '</ol>';
                return $breadCrumb = $firsttag . $secondtag . $thirdtag;
}
function get_page_list($page = ""){
    $page_list = array(
        "home_v"                => "Anasayfa",
        "about_v"               => "Hakkımızda Sayfası",
        "news_list_v"           => "Haberler Sayfası",
        "galleries"             => "Galeri Sayfası",
        "portfolio_list_v"      => "Portfolyo Sayfası",
        "reference_list_v"      => "Referanslar Sayfası",
        "service_list_v"        => "Hizmetler Sayfası",
        "course_list_v"         => "Eğitimler Sayfası",
        "brand_list_v"          => "Markalar Sayfası",
        "contact_v"             => "İletişim Sayfası",
    );
    return (empty($page)) ? $page_list : $page_list[$page];
}
function get_popup_service($page){
    $ci =& get_instance();
    $ci->load->model("Popup_model");
    $sonuc = $ci->Popup_model->get(
        array(
            "isActive" => 1,
            "page" => $page
        )
    );
    return (!empty($sonuc)) ? $sonuc : false;

}
function timeDiff($timestamp, $precision = 3)
{
        $time = time() - strtotime($timestamp);
        $a = array('decade' => 315576000, 'yıl' => 31557600, 'ay' => 2629800, 'hafta' => 604800, 'gün' => 86400, 'saat' => 3600, 'dk' => 60, 'sn' => 1);
        $i = 0;
        foreach($a as $k => $v) {
            $$k = floor($time/$v);
            if ($$k) $i++;
            $time = $i >= $precision ? 0 : $time - $$k * $v;
            $s="";
            $$k = $$k ? $$k.' '.$k.$s.' ' : '';
            @$result .= $$k;
        }
        return $result ? $result.'önce' : '1 sn önce';
} //createdAt olarak tarihi yolladığımız zaman bize çıktı olarak şimdiki tarih ile arasındaki farkı verir. precision ise mesela 1 yıl 3 ay 2 hafta 5 gün 8 saat 23dakika 45 saniye olan zaman farkının sol baştan kaç tanesini göstermek istediğimizi belirtiyor. 3 dersek yıl, ay ve haftayı gösterir.
function GetAllHelper($where = array(), $table){
    $ci =& get_instance();
    $ci->load->model('common_model');
    $sonuc = $ci->common_model->get_where_count($where, $table);
    return $sonuc;
}
function GetSum($select, $where = array(), $table){
    $ci =& get_instance();
    $ci->load->model('common_model');
    $sonuc = $ci->common_model->get_sum($select, $where, $table);

    return (empty($sonuc)) ? "sıfır" : $sonuc;
}


//Generic Helperlar
function GetLastRow($model){
    $t =& get_instance();
    $t->load->model($model);
    $sonuc = $t->$model->last_row();
    return $sonuc;
} //Herhangi bir tablodaki son satırı getirir.
function GetFirstRow($model){
    $t =& get_instance();
    $t->load->model($model);
    $sonuc = $t->$model->first_row();
    return $sonuc;
} //Herhangi bir tablodaki ilk satırı getirir.
function GetLimitResult($where = array(), $limit, $order = "id DESC", $table){
    $ci =& get_instance();
    $ci->load->model('common_model');
    $sonuc = $ci->common_model->get_limit_result($where, $limit, $order, $table);
    return $sonuc;
} //Herhangi bir tablodan limitli veri çeker. Order zorunlu değil.
function GetResult($model, $where = array(), $order = "id DESC"){
    $ci =& get_instance();
    $ci->load->model($model);
    $sonuc = $ci->$model->get_result($where, $order);
    return $sonuc;
} //Herhangi bir tablodan limitsiz veri çeker. Order zorunlu değil.
function GetKayitVarMiBoolean($model, $where = array()){
    $ci =& get_instance();
    $ci->load->model($model);
    $sonuc = $ci->$model->get($where);
    return (isset($sonuc)) ? true : false;
} //Herhangi bir tabloda aradığımız veri var mı yok mu onu boolean olarak verir.
function GetKayitVarMiBoolean2($model, $where = array(), $table){
    $ci =& get_instance();
    $ci->load->model($model);
    $sonuc = $ci->$model->get($where, $table);
    return (isset($sonuc)) ? true : false;
} //Herhangi bir tabloda aradığımız veri var mı yok mu onu boolean olarak verir.
function GetKayitVarMi($table, $where = array()){
    $ci =& get_instance();
    $ci->load->model("common_model");
    $sonuc = $ci->common_model->get($where, $table);
    return (isset($sonuc)) ? true : false;
} //Herhangi bir tabloda aradığımız veri var mı yok mu onu boolean olarak verir.
function GetOneCell($table, $where = array(), $requested_data){
    $ci =& get_instance();
    $ci->load->model('common_model');
    $datas = $ci->common_model->get($where, $table);

    return $datas->$requested_data;

}
function isPrevRecord($current_id, $table){
    $ci =& get_instance();
    $ci->load->model('common_model');
    $datas = $ci->common_model->get_limit_result(
        array(
            "isActive" => 1,
            "id <" => $current_id
        ),
        1, //limit
        "id DESC", //order_by
        $table
    );

    return $datas[0];
} //kaydın öncesindeki ilk kaydı getirir. blog sayfalarında sonraki blog-önceki blog kısmını yapmak için yazdım burayı. mesela 60 numaralı blog'un öncesindeki 59 idsi silinmişse gider 58'i alır.
function isNextRecord($current_id, $table){
    $ci =& get_instance();
    $ci->load->model('common_model');
    $datas = $ci->common_model->get_limit_result(
        array(
            "isActive" => 1,
            "id >" => $current_id
        ),
        1, //limit
        "id ASC", //order_by
        $table
    );

    return $datas[0];
} //kaydın öncesindeki ilk kaydı getirir. blog sayfalarında sonraki blog-önceki blog kısmını yapmak için yazdım burayı. mesela 60 numaralı blog'un öncesindeki 59 idsi silinmişse gider 58'i alır.
//Siteye Özel Helperlar












?>