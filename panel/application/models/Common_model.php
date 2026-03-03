<?php
class Common_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get($where = array(), $table)
    {
        return $this->db->where($where)->get($table)->row();
    }

    public function get_all($where = array(), $order = "id ASC", $table)
    {
        return $this->db->where($where)->order_by($order)->get($table)->result();
    }

    public function get_all_array($table)
    {
        return $this->db->get($table)->result_array();
    }
    public function get_join($where = array(), $table, $joinTable, $row)
        {
            return $this->db->where($where)->join($table, "$table.id = $joinTable.product_id")->get($joinTable)->row($row);
        }


    ////////////////////////////////////////////HELPER\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    public function last_row($tableName)
    {
        return $this->db->get($tableName)->last_row();
    }

    public function first_row($tableName)
    {
        return $this->db->get($tableName)->first_row();
    }

    public function get_limit_result($where, $limit, $order, $tableName)
    {
        return $this->db->where($where)->limit($limit)->order_by($order)->get($tableName)->result();
    }

    public function GetKayitVarMiBoolean($where, $tableName)
    {
        return $this->db->where($where)->get($tableName)->row();
    }

    public function get_records($where = array(), $sayfada, $page, $tableName) //pagination'da bütün kayıtları getirir
    {
        return $this->db->where($where)->limit($sayfada, $page)->order_by("id DESC")->get($tableName)->result();
    }

    public function get_count($tableName) //pagination'da toplam satır sayısını getirir.
    {
        return $this->db->get($tableName)->num_rows();
    }

    ////////////////////////////////////////////HELPER\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\




}
?>