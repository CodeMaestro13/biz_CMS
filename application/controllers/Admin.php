<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		error_reporting(0);
		// exit();

        // print_r($_SESSION);
        // exit;
	}
    
    public function index()
    {
        if($_SESSION['admin_id'] == '')
        {
            $this->login();
        }else{
            redirect(base_url('admin/dashborad'));
        }
    }

    public function leads()
    {
        // print_r($_SESSION);
        // exit();
        if($_SESSION['admin_id'] != '' )
        {

            $name = $_GET['name'];
            $mobile = $_GET['mobile'];
            $email = $_GET['email'];
            $payment = $_GET['payment'];
            $status = $_GET['status'];
            $from_date = $_GET['from_date'];
            $to_date = $_GET['to_date'] != ''? $_GET['to_date'] : $from_date;

            if ($name != '') {
                $like_conditions['shopacttbl.name'] = $name;
            }

            if ($mobile != '') {
                $like_conditions['shopacttbl.mobile'] = $mobile;
            }


            if($email != '' )
            {
                $where['shopacttbl.email'] = $email;
            }

            if($status != '')
            {
                $where['shopacttbl.status'] = $status;
            }

            if($payment != '')
            {
                $where['shopacttbl.payment_status'] = $payment;
            }

            // echo "<pre>";
            // print_r($_SESSION['admin_id']);
            // if($_SESSION['admin_id'] != '1')
            // {
            //     $where['shopacttbl.handled_by'] = $_SESSION['admin_id'];
            // }



            if($from_date != '')
            {
                $where['shopacttbl.added_on >='] = $from_date .' 00:00:00';
                $where['shopacttbl.added_on <='] = $to_date .' 00:00:00';
            }
            // print_r($where);
            // exit;
            $config['suffix'] = "?name=$name&email=$email&mobile=$mobile&payment=$payment&status=$status&form_date=$from_date&to_date=$to_date";
            $this->load->library('pagination');

            // Set Pagination Configuration
            $config['base_url'] = base_url('/admin/leads/');
            // $config['total_rows'] = $this->db->count_all_results('shopacttbl'); // Get total rows from table
            $config['total_rows'] = $this->count_lead1($where,$like_conditions);

            $config['per_page'] = 20;
            $config['uri_segment'] = 3; 
            $config['use_page_numbers'] = TRUE;
            $this->pagination->initialize($config);
            $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
            $offset = ($page > 0) ? ($page - 1) * $config['per_page'] : 0;
            $data['leads'] = $this->leadData($where,$like_conditions,$config['per_page'],$offset);

            $data['statusList'] = $this->db->select('*')->from('lead_status_tbl')->get()->result_array();
            $data['statusData'] = $this->getstatusData();
            $data['LD'] = 1;
            $data['pagination_links'] = $this->pagination->create_links();
            $this->load->view('admin/leads', $data);

        }else{
            // header('location:https://businessregistro.com/admin/login');
            redirect(base_url('admin/login'));
        }
    }

    public function getConvertedStatusData()
    {
        $status_query = $this->db->select('*')->from('lead_status_tbl')->where('status','1')->where('status_id','6')->get()->result();
        foreach($status_query as $status)
        {
            $data[] = ['name'=>$status->name ,'count' => $this->db->select('shopacttbl.shopacttblID')->from('shopacttbl')->where('shopacttbl.status',$status->status_id)->get()->num_rows()];
        }            
        return $data;
    }

    public function getstatusData()
    {
        
        $status_query = $this->db->select('*')->from('lead_status_tbl')->where('status','1')->get()->result();
        foreach($status_query as $status)
        {
            $data[] = ['name'=>$status->name,'statusId'=>$status->status_id ,'count' => $this->db->select('shopacttbl.shopacttblID')->from('shopacttbl')->where('shopacttbl.status',$status->status_id)->get()->num_rows()];
        }            
        return $data;
    }

    private function leadData($where, $like_conditions, $config, $offset)
    {
        // echo "<pre>";
        $this->db->select('shopacttbl.*, lead_status_tbl.name AS status,admin.name as handeled_by,shopacttbl.status as statusID, DATE_FORMAT(shopacttbl.added_on, "%D %b, %Y %h:%i %p") as added');
        $this->db->from('shopacttbl');
       $this->db->join('lead_status_tbl', 'shopacttbl.status = lead_status_tbl.status_id','left');
       $this->db->join('admin','shopacttbl.handled_by = admin.admin_id','left');
        if( $_SESSION['admin_id'] != 1 && $_SESSION['admin_id'] != 3 ){
            // $where1 = "shopacttbl.handled_by = '".$_SESSION['admin_id']."' OR shopacttbl.handled_by = '' ";
            $where1 = "shopacttbl.handled_by = '".$_SESSION['admin_id']."'";
            $this->db->where($where1);
            // print_r($where1);
        }
        if($where == 0 && $_SESSION['admin_id'] != 1 && $_SESSION['admin_id'] != 3)
        {
            $where2 = "shopacttbl.handled_by = '' ";
            // $this->db->where($where2);
            $this->db->or_where($where2);
        }
        if ($where > 0) { 
            $this->db->where($where);
        }

        // exit;
        if (!empty($like_conditions)) {
            foreach ($like_conditions as $field => $value) {
                $this->db->like($field, $value);
            }
        }
        $this->db->limit($config, $offset);
        $this->db->order_by('shopacttbl.last_activity', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }


     private function count_lead1($where,$like_conditions)
    {
        if( $_SESSION['admin_id'] != 1 && $_SESSION['admin_id'] != 3 ){
            // $where1 = "shopacttbl.handled_by = '".$_SESSION['admin_id']."' OR shopacttbl.handled_by = '' ";
            $where1 = "shopacttbl.handled_by = '".$_SESSION['admin_id']."'";
            $this->db->where($where1);
            // print_r($where1);
        }
        if($where == 0 )
        {
            $where2 = "shopacttbl.handled_by = '' ";
            // $this->db->where($where2);
            $this->db->or_where($where2);
        }
        if ($where > 0) {
            $this->db->where($where);
        }
        if (!empty($like_conditions)) {
            foreach ($like_conditions as $field => $value) {
                $this->db->like($field, $value);
            }
        }
        return $this->db->count_all_results('shopacttbl');
    }




    private function count_lead($where,$like_conditions)
    {
        if($_SESSION['admin_id'] != '1' && $_SESSION['admin_id'] != '3' ){
            $where = "shopacttbl.handled_by = '".$_SESSION['admin_id']."' OR shopacttbl.handled_by= '' ";
            $this->db->where($where);
        }
        if ($where > 0) {
            $this->db->where($where);
        }
        if (!empty($like_conditions)) {
            foreach ($like_conditions as $field => $value) {
                $this->db->like($field, $value);
            }
        }
        return $this->db->count_all_results('shopacttbl');
    }








    public function login()
    {  

        if($_SESSION['admin_id'] != '')
        {
            redirect(base_url('admin/dashborad'));
        }else{
            if($_SESSION['admin_id'] != '' )
            {
                redirect(base_url('admin/dashborad'));
            }else{
                $this->load->view('admin/login');
            }
        }
    }
    public function loginuser()
    {
        if($_SESSION['admin_id'] != '')
        {
            // header('location:https://businessregistro.com/admin/dashborad');
            redirect(base_url('admin/dashborad'));
        }else{    
            $name = $_POST['username'];
            $pass = $_POST['password'];

            echo $name;
            echo $pass;
            // exit();
            if($_POST['username'] && $_POST['password'])
            {
                $data = $this->db->Select('*')->from('admin')->where('username',$name)->where('password',$pass)->get()->result_array()[0];
                if($data)
                {
                    $_SESSION['admin_id'] = $data['admin_id'];
                    $_SESSION['username'] = $data['username'];
                    echo json_encode($_SESSION);
                    redirect(base_url('admin/dashborad'));
                }else{
                    redirect(base_url('admin/login'));
                }

            }else{
                echo "<script>alert('Provide Valid Details')</script>";
                redirect(base_url('admin/login'));
            }
        }
    } 

    public function dashborad()
    {
        // $data = $this->db->Select('*')->from('shopacttbl')->get()->result();
        // echo json_encode($data);
        if($_SESSION['admin_id'] != '' )
        {
            $data['DS'] = 1;
            $this->load->view('admin/dashborad');
            // redirect(base_url('admin/dashborad'));
        }else{
            $this->load->view('admin/login');
        }
    }

   public function getLeadsData()
    {
        if(isset($_SESSION['admin_id'])) {
            $leadId = $_GET['lead_id'];
            
            $data['lead_id'] = $_GET['lead_id'];
            // $query = $this->db->select('*')->from('activitytbl')->where('lead')->order_by('activitytbl',DESC)->get();
            $data['user'] = $this->db->select('*')->from('shopacttbl')->where('shopacttblID',$leadId)->get()->result_array()[0];
            $data['activity_tbl'] = $this->db->select('activitytbl.*,lead_status_tbl.name as leadName,admin.username as handeled_by')->from('activitytbl')->join('admin','activitytbl.handed_by = admin.admin_id','LEFT')->join('lead_status_tbl','activitytbl.status_id = lead_status_tbl.status_id')->where('lead_id',$leadId)->order_by('activitytbl.activitytbl','DESC')->get()->result_array();
            $data['activity_count'] = $this->db->select('count(*) as count')->from('activitytbl')->where('lead_id', $leadId)->order_by('activitytbl', 'DESC')->get()->result_array()[0];
            $data['statusList'] = $this->db->select('status_id,name')->from('lead_status_tbl')->get()->result_array();
            // echo "<pre>";
            // print_r($data);

            $this->load->view('admin/activityPopup',$data);
        }
    }

    public function getNameList()
    {
        if($_SESSION['admin_id'] != '')
        {
            $name = $_POST['name'];
            $list = $this->db->query("SELECT name FROM shopacttbl WHERE name LIKE '%$name%'")->result_array();
            echo json_encode($list);
        }else{
            echo json_encode(['status'=>'error','msg'=>'data not Fount']);
        }
    }

    public function addActivity()
    {
        if($_SESSION['admin_id'] != '' )
        {
            $actData = [
                'lead_id'=>$_POST['lead_id'],
                'description'=>$_POST['description'],
                'status_id'=>$_POST['status_id'],
                'added_on'=>date('F j, Y - h:i A'),
                'handed_by'=>$_SESSION['admin_id']
            ];
            $this->db->insert('activitytbl',$actData);

            $lead = $this->db->select('*')->from('shopacttbl')->where('shopacttblID',$_POST['lead_id'])->get()->result_array()[0];
            if($lead['handled_by'] != '')
            {
                $updateData = [
                    'payment_status'=>$_POST['payment'],
                    'last_activity'=>date('Y-m-d H:i:s'),
                    'status'=>$_POST['status_id'],
                    'discription'=>$_POST['description']
                ];
            }else{
                $updateData = [
                    'payment_status'=>$_POST['payment'],
                    'last_activity'=>date('Y-m-d H:i:s'),
                    'status'=>$_POST['status_id'],
                    'discription'=>$_POST['description'],
                    'handled_by'=>$_SESSION['admin_id']
                ];
            }

            $this->db->where('shopacttblID',$_POST['lead_id']);
            $this->db->update('shopacttbl',$updateData);
            
            echo json_encode([$updateData,'status'=>'success','msg'=>'activity added']);
        }else{
            echo json_encode(['status'=>'error','msg'=>'error']);
        }
    }

    public function addLead()
    {
        if($_SESSION['admin_id'] != '')
        {
            $data['statusList'] = $this->db->select('status_id,name')->from('lead_status_tbl')->get()->result_array();
            $data['bdeList'] = $this->db->select('admin_id,name')->from('admin')->get()->result_array();

            $this->load->view('admin/add_lead',$data);
        }else{
            echo json_encode(['status'=>'error','msg'=>'error']);
        }
    }

    public function saveNewLead()
    {
        if($_SESSION['admin_id'] != '')
        {
            $data1 = 
            [
                'name'=>$_POST['name'],
                'mobile'=>$_POST['mobile'],
                'email'=>$_POST['mail'],                
                'business_disciption'=>$_POST['businessDetails'],
                'discription'=>$_POST['leaddiscription'],
                'payment_status'=>'Pending',
                'status'=>$_POST['status'],
                'handled_by'=> $_POST['bdeid'],
                'added_on'=> date('Y-m-d H:i:s'),
                'last_activity'=> date('Y-m-d H:i:s')
            ];
            $this->db->insert('shopacttbl',$data1);
            $leadId = $this->db->insert_id();

            $actData = [
                'lead_id'=>$leadId,
                'description'=>$_POST['leaddiscription'],
                'status_id'=>$_POST['status'],
                'added_on'=>date('F j, Y - h:i A')
            ];
            $this->db->insert('activitytbl',$actData);
            $actId = $this->db->insert_id();
		// print_r($data1);
            echo json_encode(['status'=>'success']);
            
        }else{
            echo json_encode(['status'=>'error','msg'=>'error']);
        }
    }

    private function updaloadFile($csvname)
    {
        if($_FILES[$csvname]['name']!="")
        {
            $filename=time().date('Y_m_d');
            move_uploaded_file($_FILES[$csvname]["tmp_name"],'uploads/excel/'.$filename);
            $_POST[$csvname]=$filename;
            return $filename;
        }
        else
        {
            return "";
        }
    }

    private function uploadCsv($fileName) {
        $file = base_url().'uploads/excel/'.$fileName; // Path to your CSV file

        $handle = fopen($file, "r");

        $data1 = [];
        if ($handle !== FALSE) {
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                // Check if any field is empty
                if (!empty($data[0]) && !empty($data[1]) && !empty($data[2])) {
                    // Assuming the first row is a header, skip it
                    if($data[0] != 'name'){
                        $data_to_insert = array(
                                'name' => $data[0],
                                'email' => $data[1],
                                'mobile' => $data[2],
                                'business_disciption' => $data[3],
                                'payment_status' => 'Pending',
                                'added_on'=> date('Y-m-d H:i:s'),
                                'last_activity'=> date('Y-m-d H:i:s')
                        );
                        // Append the data to the $data1 array
                        $data1[] = $data_to_insert;
                        // Insert the data into the database
                        $this->db->insert('shopacttbl', $data_to_insert);
                    }
                    // print_r($data1);
                } else {
                    // If any field is empty, stop the uploading process
                    fclose($handle);
                    return "One or more fields are empty. Uploading stopped.";
                }
            }
            fclose($handle);
        }
        return "CSV data imported successfully.";
    }


    public function uploadCSVPage()
    {
        $this->load->view('admin/csvform');
    }

    public function uploadCSVsubmit()
    {   
        if($_SESSION['admin_id'] != '')
        {    
            $up = $this->updaloadFile('csvfile');
            $this->uploadCsv($up);

            // echo "<pre>";
            print_r($up);
            // exit;
            // redirect(base_url('admin/leads'));
             echo "<script>window.history.go(-1);</script>";
        }else{
            redirect(base_url('admin/login'));
            // echo json_encode(['status'=>'error']);
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect(base_url('admin/login'));
    }

    public function Converted_leads()
    {
         if($_SESSION['admin_id'] != '' )
        {

            $name = $_GET['name'];
            $mobile = $_GET['mobile'];
            $email = $_GET['email'];
            $payment = $_GET['payment'];
            $status = 6;
            $from_date = $_GET['from_date'];
            $to_date = $_GET['to_date'] != ''? $_GET['to_date'] : $from_date;

            if ($name != '') {
                $like_conditions['shopacttbl.name'] = $name;
            }

            if ($mobile != '') {
                $like_conditions['shopacttbl.mobile'] = $mobile;
            }


            if($email != '' )
            {
                $where['shopacttbl.email'] = $email;
            }

            if($status != '')
            {
                $where['shopacttbl.status'] = $status;
            }

            if($payment != '')
            {
                $where['shopacttbl.payment_status'] = $payment;
            }

            if($from_date != '')
            {
                $where['shopacttbl.added_on >='] = $from_date .' 00:00:00';
                $where['shopacttbl.added_on <='] = $to_date .' 00:00:00';
            }
            // print_r($where);
            $config['suffix'] = "?name=$name&email=$email&mobile=$mobile&payment=$payment&form_date=$from_date&to_date=$to_date";
            $this->load->library('pagination');

            // Set Pagination Configuration
            $config['base_url'] = base_url('/admin/Converted_leads/');
            // $config['total_rows'] = $this->db->count_all_results('shopacttbl'); // Get total rows from table
            $config['total_rows'] = $this->count_lead($where,$like_conditions);

            $config['per_page'] = 20;
            $config['uri_segment'] = 3; 
            $config['use_page_numbers'] = TRUE;

            $this->pagination->initialize($config);
            $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
            $offset = ($page > 0) ? ($page - 1) * $config['per_page'] : 0;
            $data['leads'] = $this->leadData($where,$like_conditions,$config['per_page'],$offset);

            $data['statusList'] = $this->db->select('*')->from('lead_status_tbl')->get()->result_array();
            $data['statusData'] = $this->getConvertedStatusData();
            $data['CLD'] = 1;
            $data['pagination_links'] = $this->pagination->create_links();
            $this->load->view('admin/conveted_leads', $data);

        }else{
            // header('location:https://businessregistro.com/admin/login');
            redirect(base_url('admin/login'));
        }
    }

    public function updateCallLead()
    {
        if (isset($_SESSION['admin_id']) && isset($_GET['id'])) 
        {

            $data['session'] = $_SESSION;
            $lead = $this->db->Select('*')->from('shopacttbl')->where('shopacttblID',$_GET['id'])->get()->result()[0];
            if($lead->handled_by)
            {

                $check_bd = $this->db->select('username')->from('admin')->where('admin_id',$lead->handled_by)->get()->result_array()[0];
                echo json_encode(['status'=>'alert','msg'=>'Lead Handeled By '.$check_bd['username']]);

            }else{

                $actData = [
                    'lead_id'=>$_GET['id'],
                    'handed_by'=>$_SESSION['admin_id'],
                    'description'=>'Calling',
                    'status_id'=>7,
                    'added_on'=>date('F j, Y - h:i A')
                ];
                $this->db->insert('activitytbl',$actData);

                $upData = [
                    'status'=>7,
                    'handled_by'=>$_SESSION['admin_id'],
                    'last_activity'=>date('Y-m-d H:i:s')
                ];
                $this->db->where('shopacttblID', $_GET['id']);
                $this->db->update('shopacttbl',$upData);

                echo json_encode(['status'=>'success','msg'=>'lead Updated.']);
                
            }
        }   
    }

    public function getCsvForm()
    {
        $this->load->view('admin/getcsvform');
    }


}