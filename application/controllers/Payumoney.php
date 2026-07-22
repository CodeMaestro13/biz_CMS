<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payumoney extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		error_reporting(0);
		$this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');

		// exit();
	}

    public function index()
    {
        echo "hello";
    }


    public function getbusinessregistro(){
		$txnid = 'BR'.rand(100,999).time();
		$services = $this->db->select('servicesName')->where_in('servicesTblId', $_POST['services'])->get('services_tbl')->result_array();
		// echo "<pre>";
		// print_r($services);
		// print_r($_POST);
        // exit;
		// $this->db->insert('shopacttbl',$_POST);

		$options = $_POST['services'] ?? [];
		$options = is_array($options) ? $options : [];
		$option_values = implode(", ", $options);
		if($_POST['name'] && $_POST['email'] && $_POST['mobile'] && $option_values){
			$data1 = 
			[
				'name'=>$_POST['name'],
				'mobile'=>$_POST['mobile'],
				'email'=>$_POST['email'],
				'services'=>$option_values,
				'businessName'=>$_POST['businessName'],
				'address'=>$_POST['address'],
				'city'=>$_POST['city'],
				'taluka'=>$_POST['taluka'],
				'state'=>$_POST['state'],
				'district'=>$_POST['district'],
				'Pincode'=>$_POST['Pincode'],
				'business_disciption'=>$_POST['business_disciption'],
				'amount'=>$_POST['amount'],
				'txnid'=>$txnid,
				'payment_status'=>'Pending',
				'added_on'=> date('Y-m-d H:i:s'),
				'last_activity'=> date('Y-m-d H:i:s')
			];
			$this->db->insert('shopacttbl',$data1);
		// print_r($data1);
		}
		// exit();
		foreach($services as $ser) {
			$message .= $ser['servicesName'] . ', ';
		}
		$this->load->library('email');
		$this->email->set_mailtype("html");
		$this->email->from('info@businessregistro.com', 'Businessregistro');
		$this->email->to('kadukar.prashant2@gmail.com');
		$this->email->subject('New Lead From Businessregistro');
		$this->email->message('Name=' .$_POST['name'].'<br>'.'Contact='.$_POST['mobile'].'<br>'.'E-mail='.$_POST['email'].'<br>'.'Product Information='.$message.'<br>'.'businessName='.$_POST['businessName'].'<br>'.'address='.$_POST['address'].'<br>'.'city='.$_POST['city'].'<br>'.'taluka='.$_POST['taluka'].'<br>'.'state='.$_POST['state'].'<br>'.'district='.$_POST['district'].'<br>'.'Pincode='.$_POST['Pincode'].'<br>'.'business_disciption='.$_POST['business_disciption'].'<br>'.'txnid='.$txnid);
		$this->email->send();
		
		// echo $message;
		$data = [
			'name'=>$_POST['name'],
			'phone'=>$_POST['mobile'],
			'email'=>$_POST['email'],
			'amount'=>$_POST['amount'],
			'productInfo'=> $message,
			'txnid'=>$txnid,
            'cancerlUrl'=>$_POST['cancerlUrl']
		];

        // echo "<pre>";
        // print_r($data);
        // exit;



			// for Privyr CRM
			$curl = curl_init();

			curl_setopt_array($curl, array(
					CURLOPT_URL => 'https://www.privyr.com/api/v1/incoming-leads/0vZfjMQw/ngPjTdKH#generic-webhook',
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_ENCODING => '',
					CURLOPT_MAXREDIRS => 10,
					CURLOPT_TIMEOUT => 0,
					CURLOPT_FOLLOWLOCATION => true,
					CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					CURLOPT_CUSTOMREQUEST => 'POST',
					CURLOPT_POSTFIELDS => array(
						'name'=>$_POST['name'],
						'phone'=>$_POST['mobile'],
						'email'=>$_POST['email']
					),
			));
			$response = curl_exec($curl);

			curl_close($curl);
			// echo $response;

		// print_r($data);
		// exit();
		$this->load->view('payu/businessRegistroAllServicess',$data);
	}


















}?>