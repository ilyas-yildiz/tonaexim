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
    public function add($data = array(), $table)
    {
        return $this->db->insert($table, $data);
    }
    public function update($where = array(), $data = array(), $table)
    {
        return $this->db->where($where)->update($table, $data);
    }
    public function get_sum($select, $where = array(), $table)
    {
        return $this->db->select_sum($select)->where($where)->get($table)->row();
    }
    ////////////////////////////////////////////HELPER\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    public function last_row($table)
    {
        return $this->db->get($table)->last_row();
    }
    public function first_row($table)
    {
        return $this->db->get($table)->first_row();
    }
    public function get_limit_result($where, $limit, $order, $table)
    {
        return $this->db->where($where)->limit($limit)->order_by($order)->get($table)->result();
    }
    public function get_limit_result_array($where = array(), $limit, $order, $table)
    {
        return $this->db->where($where)->limit($limit)->order_by($order)->get($table)->result_array();
    }
    // eşleşen kayıtların bütün verileri.
    public function getData($search = "", $where = array(), $order, $table)
    {
        $this->db->where($where);
        if ($search != '') {
            $this->db->group_start();
            $this->db->like('baslik', $search);
//            $this->db->or_like('description', $search);
            $this->db->group_end();
        }
        $this->db->limit(10);
        $this->db->order_by($order);
        $query = $this->db->get($table);
        return $query->result_array();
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
    public function get_where_count($where = array(), $table) //where şartıyla eşleşen toplam satır sayısını getirir.
    {
        return $this->db->where($where)->get($table)->num_rows();
    }
    ////////////////////////////////////////////HELPER\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
    public function created_url($where = array(), $table, $data = array())
    {
        return $this->db->where($where)->update($table, $data);
    }
}
?>