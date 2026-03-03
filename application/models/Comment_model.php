<?php
class Comment_model extends CI_Model
{
    public $tableName = "comments";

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


    public function add($data = array())
    {
        return $this->db->insert($this->tableName, $data);
    }

    public function update($where = array(), $data = array())
    {
        return $this->db->where($where)->update($this->tableName, $data);
    }

    public function setViews($id)
        {
            $this->db->set('views', 'views+ 1', FALSE);
            $this->db->where('id', $id);
            $this->db->update($this->tableName);
        }

    public function delete($where = array())
    {
        return $this->db->where($where)->delete($this->tableName);
    }

    public function get_result($where = array(), $order) //pagination'da bütün kayıtları getirir
    {
        return $this->db->where($where)->order_by($order)->get($this->tableName)->result();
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

    ////////////////////////////////////////////HELPER\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\




}
?>