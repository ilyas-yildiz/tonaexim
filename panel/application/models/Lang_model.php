<?php

class Lang_model extends CI_Model
{

    public $tableName = "lang";

    public function __construct()
    {
        parent::__construct();

    }

    public function get($where = array())
    {
        return $this->db->where($where)->get($this->tableName)->row();
    }

    /** Tüm Kayıtları bana getirecek olan metot.. */
    public function get_all($where = array(), $order = "id ASC")
    {
        return $this->db->where($where)->order_by($order)->get($this->tableName)->result();
    }

    public function get_all_search($where = array(), $q = "", $per_page, $page, $order = "id ASC")
    {
        return $this->db
            ->where($where)
            ->like('lang', $q)
            ->or_like('id', $q)
            ->limit($per_page, $page)
            ->order_by($order)
            ->get($this->tableName)
            ->result();
    }

    public function add($data = array())
    {
        return $this->db->insert($this->tableName, $data);
    }

    public function update($where = array(), $data = array())
    {
        return $this->db->where($where)->update($this->tableName, $data);
    }

    public function delete($where = array())
    {
        return $this->db->where($where)->delete($this->tableName);
    }

    public function get_lang($where = array()){

        return $this->db->where($where)->get("lang")->result();

    }

    public function get_count($where = array())
    {
        return $this->db->where($where)->count_all($this->tableName);
    }

    public function get_count_like($where = array(), $q) //search sonucuna göre toplam kayıt sayısı
    {
        return $this->db->where($where)->like("lang", $q)->or_like("id", $q)->get($this->tableName)->num_rows();
    }


    ////////////////////////////////////////////HELPER\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    public function last_row()
    {
        return $this->db->get($this->tableName)->last_row();
    }

    public function first_row()
    {
        return $this->db->get($this->tableName)->first_row();
    }

    public function get_limit_result($where, $limit, $order)
    {
        return $this->db->where($where)->limit($limit)->order_by($order)->get($this->tableName)->result();
    }

    public function get_result($where, $order)
    {
        return $this->db->where($where)->order_by($order)->get($this->tableName)->result();
    }

    public function GetKayitVarMiBoolean($where)
    {
        return $this->db->where($where)->get($this->tableName)->row();
    }

    public function get_records($where = array(), $sayfada, $page) //pagination'da bütün kayıtları getirir
    {
        return $this->db->where($where)->limit($sayfada, $page)->order_by("id DESC")->get($this->tableName)->result();
    }


    ////////////////////////////////////////////HELPER\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    
}
