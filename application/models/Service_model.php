<?php

class Service_model extends CI_Model
{

    public $tableName = "services";

    public function __construct()
    {
        parent::__construct();

    }

    public function get($where = array())
    {
        return $this->db->where($where)->get($this->tableName)->row();
    }

    public function get_all($where = array(), $order = "id ASC")
    {
        return $this->db->where($where)->order_by($order)->get($this->tableName)->result();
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

    public function get_all_number($where = array())
    {
        $number = $this->db->where($where)->get($this->tableName);
        return $rowcount = $number->num_rows();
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

    public function GetKayitVarMiBoolean($where)
    {
        return $this->db->where($where)->get($this->tableName)->row();
    }

    public function get_records($where = array(), $sayfada, $page) //pagination'da bütün kayıtları getirir
    {
        return $this->db->where($where)->limit($sayfada, $page)->order_by("id DESC")->get($this->tableName)->result();
    }

    public function get_count() //pagination'da toplam satır sayısını getirir.
    {
        return $this->db->get($this->tableName)->num_rows();
    }

    public function get_result($where = array(), $order) //pagination'da bütün kayıtları getirir
    {
        return $this->db->where($where)->order_by($order)->get($this->tableName)->result();
    }

    ////////////////////////////////////////////HELPER\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
}
