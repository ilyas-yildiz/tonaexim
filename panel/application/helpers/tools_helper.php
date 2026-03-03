<?php
//default helperlar
function convertToSEO($text)
{
    $turkce = array("ç", "Ç", "ğ", "Ğ", "ü", "Ü", "ö", "Ö", "ı", "İ", "ş", "Ş", ".", ",", "!", "'", "\"", "/", " ", "?", "*", "_", "|", "=", "(", ")", "[", "]", "{", "}", ":", "%", "&");
    $convert = array("c", "c", "g", "g", "u", "u", "o", "o", "i", "i", "s", "s", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-", "-");
    $text = strtolower(str_replace($turkce, $convert, $text));
    $text = preg_replace('/[^a-z0-9\-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}
function get_readable_date($date)
{
    return strftime('%e %B %Y', strtotime($date));
}
function tarih($tarih)
{
    if (!empty($tarih)) {
        $parcala = explode("-", $tarih);
        return $parcala[2] . "-" . $parcala[1] . "-" . $parcala[0];
    }
} //dbye kaydederken bunu kullanıyoruz.
function dttarih($tarih)
{
    if ($tarih != "0000-00-00") {
        if (!empty($tarih)) {
            $tarih = substr($tarih, 0, 10);
            $parcala = explode("-", $tarih);
            echo $parcala[2] . "-" . $parcala[1] . "-" . $parcala[0];
        }
    }
} //üsttekiyle tek farkı bunun direkt echo ile yazdırılıyor oluşu.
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
function send_email($toEmail = "", $subject = "", $message = ""){
    $t = &get_instance();
    $t->load->model("emailsettings_model");
    $email_settings = $t->emailsettings_model->get(
        array(
            "isActive"  => 1
        )
    );
    $config = array(
        "protocol"   => $email_settings->protocol,
        "smtp_host"  => $email_settings->host,
        "smtp_port"  => $email_settings->port,
        "smtp_user"  => $email_settings->user,
        "smtp_pass"  => $email_settings->password,
        "starttls"   => true,
        "charset"    => "utf-8",
        "mailtype"   => "html",
        "wordwrap"   => true,
        "newline"    => "\r\n"
    );
    $t->load->library("email", $config);
    $t->email->from($email_settings->from, $email_settings->user_name);
    $t->email->to($toEmail);
    $t->email->subject($subject);
    $t->email->message($message);
    return $t->email->send();
}
function get_settings(){
    $t = &get_instance();
    $t->load->model("settings_model");
    if($t->session->userdata("settings")){
        $settings = $t->session->userdata("settings");
    } else {
        $settings = $t->settings_model->get();
        if(!$settings) {
            $settings = new stdClass();
            $settings->company_name = "AKİAD";
            $settings->logo         = "default";
        }
        $t->session->set_userdata("settings", $settings);
    }
    return $settings;
}
function get_settings_corporate(){
    $t = &get_instance();
    $settings = $t->session->userdata("corporate");
    if(empty($settings)){

        $t->load->model("corporate_model");

        $settings = $t->corporate_model->get();

        $t->session->set_userdata("corporate", $settings);
    }
    return $settings;
}

function upload_picture($file, $uploadPath, $width, $height, $name)
{
    $t = &get_instance();
    $t->load->library("simpleimagelib");

    // EXIF verisini kontrol et
    if (function_exists('exif_read_data')) {
        $exif = @exif_read_data($file);
        $orientation = isset($exif['Orientation']) ? $exif['Orientation'] : null;
    } else {
        $orientation = null;
    }

    $absUploadPath = FCPATH . rtrim($uploadPath, '/') . '/';

    if (!empty($width) && !empty($height)) {
        $targetDir = "{$absUploadPath}{$width}x{$height}";
        if (!is_dir($targetDir)) {
            if(!@mkdir($targetDir, 0777, true)){
                $err = error_get_last();
                echo "Görsel klasörü oluşturulamadı: {$targetDir}. Hata: " . ($err['message'] ?? 'Yetki Hatası');
                return false;
            }
        }
        $upload_error = false;
        try {
            $simpleImage = $t->simpleimagelib->get_simple_image_instance();
            $simpleImage->fromFile($file);

            // Eğer EXIF Orientation bilgisi varsa, doğru yöne döndür
            if ($orientation) {
                switch ($orientation) {
                    case 3:
                        $simpleImage->rotate(180);
                        break;
                    case 6:
                        $simpleImage->rotate(90);
                        break;
                    case 8:
                        $simpleImage->rotate(-90);
                        break;
                }
            }

            $simpleImage->thumbnail($width, $height, 'center')
                ->toFile("{$targetDir}/$name", null, 100);
        } catch (\Throwable $err) {
            $error        = "SimpleImage Hatası ({$width}x{$height}): " . $err->getMessage();
            $upload_error = true;
        }
        if ($upload_error) {
            echo $error;
            return false;
        } else {
            return true;
        }
    } else {
        $targetDir = "{$absUploadPath}resize_images";
        if(!is_dir($targetDir)){
            if(!@mkdir($targetDir, 0777, true)){
                $err = error_get_last();
                echo "Resize klasörü oluşturulamadı: {$targetDir}. Hata: " . ($err['message'] ?? 'Yetki Hatası');
                return false;
            }
        }
        $upload_error = false;
        try {
            $simpleImage = $t->simpleimagelib->get_simple_image_instance();
            $simpleImage->fromFile($file);

            // EXIF bilgisine göre döndür
            if ($orientation) {
                switch ($orientation) {
                    case 3:
                        $simpleImage->rotate(180);
                        break;
                    case 6:
                        $simpleImage->rotate(90);
                        break;
                    case 8:
                        $simpleImage->rotate(-90);
                        break;
                }
            }

            $simpleImage->toFile("{$targetDir}/$name", null, 100);
        } catch (\Throwable $err) {
            $error =  "SimpleImage Hatası (Resize): " . $err->getMessage();
            $upload_error = true;
        }
        if($upload_error){
            echo $error;
            return false;
        } else {
            return true;
        }
    }
}

function upload_dosya($uploadPath, $name){
    $t = &get_instance();

    // Eğer klasör yoksa oluştur
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    // Upload yapılandırmaları
    $config['file_name']     = $name;
    $config['upload_path']   = FCPATH . $uploadPath . '/';
    $config['allowed_types'] = 'pdf|doc|docx|mp4';

    $t->load->library('upload', $config);

    // Dosya yükleme işlemi
    if (!$t->upload->do_upload("file_url")) {
        // Hata mesajını döndür
        return $t->upload->display_errors('', '');
    } else {
        // Başarıyla yüklendiğinde dosyanın yolunu döndür
        return $t->upload->data('full_path');
    }
} //tek bir dosya (pdf,doc veya docx) yükleneceği zaman kullanılabilir.
function get_picture($path = "", $picture = "", $resolution = "50x50"){
    if($picture != ""){
        if(file_exists(FCPATH . "uploads/$path/$resolution/$picture")){
            $picture = base_url("uploads/$path/$resolution/$picture");
        } else {
            $picture = base_url("assets/assets/images/default_image.png");
        }
    } else {
        $picture = base_url("assets/assets/images/default_image.png");
    }
    return $picture;
}
function get_picture_resize($path = "", $picture = ""){
    if($picture != ""){
        if(file_exists(FCPATH . "uploads/$path/$picture")){
            $picture = base_url("uploads/$path/$picture");
        } else {
            $picture = base_url("assets/assets/images/default_image.png");
        }
    } else {
        $picture = base_url("assets/assets/images/default_image.png");
    }
    return $picture;
}
function get_page_list($page =""){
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
function get_user_roles($moduleName = ""){
    $t = &get_instance();
    return $t->session->userdata("user_roles");
}
function setUserRoles(){
    $t = &get_instance();
    $t->load->model("user_roles_model");
    $user_roles = $t->user_roles_model->get_all(
        array(
            "isActive" => 1
        )
    );
    $roles = array();
    foreach ($user_roles as $role){
        $roles[$role->id] = $role->permissions;
    }
    $t->session->set_userdata("user_roles", $roles);
}
function convertToMaps($text) //haritaya iframe eklerken <> tagları sorun yaratıyordu.
{
    $gelen  = array("&lt;","&gt;");
    $convert = array("<",">");
    return str_replace($gelen, $convert, $text);
}
function get_categories(){
    $t = &get_instance();
    $t->load->model("category_model");
    $categories = $t->category_model->get_categories(
        array(
            "isActive" => 1
        ));
    return $categories;
}
function rrmdir($dir)
{
    if (is_dir($dir))
    {
        $objects = scandir($dir);

        foreach ($objects as $object)
        {
            if ($object != '.' && $object != '..')
            {
                if (filetype($dir.'/'.$object) == 'dir') {rrmdir($dir.'/'.$object);}
                else {unlink($dir.'/'.$object);}
            }
        }

        reset($objects);
        return $result = rmdir($dir);
    }
}

//generic helperlar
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
function GetLimitResult($model, $where = array(), $limit, $order = "id DESC"){
    $ci =& get_instance();
    $ci->load->model($model);
    $sonuc = $ci->$model->get_limit_result($where, $limit, $order);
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
function GetKayitVarMi($table, $where = array()){
    $ci =& get_instance();
    $ci->load->model("common_model");
    $sonuc = $ci->common_model->get($where, $table);
    return (isset($sonuc)) ? true : false;
} //Herhangi bir tabloda aradığımız veri var mı yok mu onu boolean olarak verir.
function DrawPrevUrl(){
    $url = @$_SERVER['HTTP_REFERER'];
    return $url;
} //bir önceki sayfanın urlsini veriyor.
function AboutUsDesc($id, $desc){
    $ci =& get_instance();
    $ci->load->model("Settings_model");
    $ci->Settings_model->update(
        array(
            "id" => $id
        ),
        array(
            "description" => $desc
        )
    );
}
function GetOneCell($table, $where = array(), $requested_data){
    $ci =& get_instance();
    $ci->load->model('common_model');
    $datas = $ci->common_model->get($where, $table);

    return $datas->$requested_data;

}


