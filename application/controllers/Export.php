<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Export extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load the database library
        $this->load->database();
        // Load the helper for file handling
        $this->load->model('Csv_model');

        $this->load->helper('file');
        $this->load->helper('download');
        header('Content-Type: application/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=lead_data.csv');
        header('Content-Type: text/csv');
        header('Pragma: no-cache');
        header('Expires: 0');

    }
    public function index()
    {
        print_r('Say Hello!');
    }

    public function csv() {
        $where = [];
        $where['a.added_on > '] = $_POST['fromDate'];


        $dateString1 = $_POST['fromDate'];
        $date1 = new DateTime($dateString1);
        $fromDateFor = $date1->format('F j, Y');

        $dateString2 = $_POST['toDate'];
        $date2 = new DateTime($dateString2);
        $toDateFor = $date2->format('F j, Y');


        $where['a.added_on > '] = $fromDateFor;
        $where['a.added_on <= '] = $toDateFor. '- 12:00 AM';
        $bde = $_POST['bde'];

        if($bde != '' )
        {
            $where['a.handed_by'] = $_POST['bde'];
        }
        $file = fopen('php://output', 'w');
        $data = $this->Csv_model->get_all_users2($where);
        // echo "<pre>";
        // print_r($this->db->last_query());
        // print_r($data);
        // exit();
        $file = fopen('php://output', 'w');
        fwrite($file, "\xEF\xBB\xBF");
        fputcsv($file, ['Name', 'Mobile', 'Email', 'Handled By','Status','Added Date','Description','Activity Date','Business Details']);
        foreach ($data as $row) {
            fputcsv($file, $row);
        }
        fclose($file);
        exit();
    }

    
}
