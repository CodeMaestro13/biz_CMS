<?php
class Csv_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        // Load the database library
        $this->load->database();
    }

    public function get_all_users($where = array()) {
        $this->db->select('a.name, a.mobile, a.email,b.name as handled_by,c.name as status,a.added_on as Date');
        $this->db->from('shopacttbl a');    
        $this->db->join('admin b','b.admin_id = a.handled_by','left');
        $this->db->join('lead_status_tbl c','c.status_id = a.status','left');
        if (!empty($where)) {
            $this->db->where($where);
        }
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_all_users2($where = array()) {
        $this->db->select('b.name as Name,b.mobile as Mobile,b.email as Email, d.name as BDE,c.name as leadStatus,DATE_FORMAT(b.added_on , "%D %b, %Y %h:%i %p" ) as AddedDate,a.description as description,a.added_on as actvityDate,CONCAT(b.businessName, b.aaplavyavsay, b.discription, business_disciption) AS business_det');
        $this->db->from('activitytbl a');
        $this->db->join('shopacttbl b','b.shopacttblID = a.lead_id','left');
        $this->db->join('lead_status_tbl c','c.status_id = a.status_id','left');
        $this->db->join('admin d','d.admin_id = a.handed_by');
        if (!empty($where)) {
            $this->db->where($where);
        }    
        return $this->db->get()->result_array();
    }
}
