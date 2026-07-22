<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Datasave extends CI_Controller {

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
		$che_mail = $_POST['email'];
		$check_mail = $this->db->query("SELECT * FROM shopacttbl WHERE email = ? ORDER BY shopacttblID desc", [$che_mail])->result_array()[0];
		
		if($check_mail != 0 ){
			$data = [
				'last_activity'=> date('Y-m-d H:i:s'),
				'status'=> 1
			];
			$this->db->where('shopacttblID',$check_mail['shopacttblID']);
			$this->db->update('shopacttbl',$data);
			header('location:https://bizregistro.com/thank-you/');
		}else{
			$options = $_POST['service'] ?? [];
			$options = is_array($options) ? $options : [];
			$option_values = implode(", ", $options);
			if($_POST['name'] && $_POST['email'] && $_POST['number'] && $option_values){
				$data = 
				[
					'name'=>$_POST['name'],
					'number'=>$_POST['number'],
					'email'=>$_POST['email'],
					'service'=>$option_values
				];

				$this->db->insert('lead_tbl',$data);


				$data1 = 
				[
					'name'=>$_POST['name'],
					'mobile'=>$_POST['number'],
					'email'=>$_POST['email'],                
					'services'=>$option_values,
					'payment_status'=>'Pending',
					'status'=>1,
					'added_on'=> date('Y-m-d H:i:s'),
					'last_activity'=> date('Y-m-d H:i:s')
				];
				$this->db->insert('shopacttbl',$data1);
					// for Privyr CRM
				$curl = curl_init();

				curl_setopt_array($curl, array(
						CURLOPT_URL => 'https://www.privyr.com/api/v1/incoming-leads/0vZfjMQw/Lo5ikUXX#generic-webhook',
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_ENCODING => '',
						CURLOPT_MAXREDIRS => 10,
						CURLOPT_TIMEOUT => 0,
						CURLOPT_FOLLOWLOCATION => true,
						CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
						CURLOPT_CUSTOMREQUEST => 'POST',
						CURLOPT_POSTFIELDS => array(
											'name'=>$_POST['name'],
											'phone'=>$_POST['number'],
											'email'=>'nuLL'
										),
				));

				$response = curl_exec($curl);

				curl_close($curl);
				// echo $response;


				$services = $this->db->select('servicesName')->where_in('servicesTblId', $_POST['service'])->get('services_tbl')->result_array();
				echo "<pre>";
				print_r($services);
				foreach($services as $ser) {
					$message .= $ser['servicesName'] . ', ';
				}


				$this->load->library('email');
				$this->email->set_mailtype("html");
				$this->email->from('info@bizregistro.com', 'bizregistro');
				$this->email->to('kadukar.prashant2@gmail.com');
				// $this->email->to('suhasborkar80@gmail.com');
				// $this->email->cc('another@another-example.com');
				// $this->email->bcc('them@their-example.com');
				$this->email->subject('New Lead From bizregistro');
				$this->email->message('Name=' .$_POST['name'].'<br>'.'Contact='.$_POST['number'].'<br>'.'E-mail='.$_POST['email'].'<br>'.'Services='.$message);
				$hello = $this->email->send();

				// print_r($hello);
				// exit();
				// header('location:https://bizregistro.com/thank-you/');
				header('location:https://bizregistro.com/thank-you/');
			}else{
				if(!$_POST['name'])
				{
					echo  "Enter Your Name <br>";
				}
				if(!$_POST['number'])
				{
					echo  "Enter Your Mobile Number <br>";
				}
				if(!$_POST['email'])
				{
					echo  "Enter Your E-mail<br>";
				}
				if(!$option_values)
				{
					echo  "Select Any Service";
				}
				echo "<a href=".$_SERVER['HTTP_REFERER'].">Go Back</a>";
			}
		}
    }


	public function ContactUs()
	{
		// for Privyr CRM
		$curl = curl_init();

				curl_setopt_array($curl, array(
						CURLOPT_URL => 'https://www.privyr.com/api/v1/incoming-leads/0vZfjMQw/Lo5ikUXX#generic-webhook',
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_ENCODING => '',
						CURLOPT_MAXREDIRS => 10,
						CURLOPT_TIMEOUT => 0,
						CURLOPT_FOLLOWLOCATION => true,
						CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
						CURLOPT_CUSTOMREQUEST => 'POST',
						CURLOPT_POSTFIELDS => array(
											'name'=>$_POST['name'],
											'phone'=>$_POST['number'],
											'email'=>'nuLL'
										),
				));

				$response = curl_exec($curl);

				curl_close($curl);
		// echo $response;
		
		if($_POST['name'] && $_POST['number'] && $_POST['email'] && $_POST['message'] )
		{
			$data = [
				'name'=>$_POST['name'],
				'number'=>$_POST['number'],
				'email'=>$_POST['email'],
				'message'=>$_POST['message']
			];
			$this->db->insert('contactUsTbl',$data);
			header('location:https://bizregistro.com/thank-you/');
		}else{
			header('location:https://bizregistro.com/thank-you/');
		}
	}

	public function getShopActSave(){
		$txnid = 'BR'.rand(100,999).time();
		$services = $this->db->select('servicesName')->where_in('servicesTblId', $_POST['services'])->get('services_tbl')->result_array();
		// echo "<pre>";
		// print_r($services);
		// print_r($_POST);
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
		$this->email->from('info@bizregistro.com', 'bizregistro');
		$this->email->to('kadukar.prashant2@gmail.com');
		$this->email->subject('New Lead From bizregistro');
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
						CURLOPT_URL => 'https://www.privyr.com/api/v1/incoming-leads/0vZfjMQw/Lo5ikUXX#generic-webhook',
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_ENCODING => '',
						CURLOPT_MAXREDIRS => 10,
						CURLOPT_TIMEOUT => 0,
						CURLOPT_FOLLOWLOCATION => true,
						CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
						CURLOPT_CUSTOMREQUEST => 'POST',
						CURLOPT_POSTFIELDS => array(
											'name'=>$_POST['name'],
											'phone'=>$_POST['number'],
											'email'=>'nuLL'
										),
				));

				$response = curl_exec($curl);

				curl_close($curl);
			// echo $response;

		// print_r($data);
		// exit();
		$this->load->view('payu/payu',$data);
	}



	public function new()
    {	

		$che_mail = $_POST['number'];
		$check_mail = $this->db->query("SELECT * FROM shopacttbl WHERE mobile = ?  AND added_on >= NOW() - INTERVAL 1 DAY ORDER BY shopacttblID desc", [$che_mail])->result_array()[0];
		
		if($check_mail != 0 ){
			$data = [
				'last_activity'=> date('Y-m-d H:i:s'),
				'discription'=> 'New Request',
				'status'=> 1
			];
			$this->db->where('shopacttblID',$check_mail['shopacttblID']);
			$this->db->update('shopacttbl',$data);
			header('location:https://bizregistro.com/thank-you/');
		}else{
			$options = $_POST['service'] ?? [];
			$options = is_array($options) ? $options : [];
			$option_values = implode(", ", $options);
			if($_POST['name'] && $_POST['number'] && $option_values){
				$data = 
				[
					'name'=>$_POST['name'],
					'number'=>$_POST['number'],
					'email'=>$_POST['email'],
					'service'=>$option_values
				];

				$this->db->insert('lead_tbl',$data);


				$data1 = 
				[
					'name'=>$_POST['name'],
					'mobile'=>$_POST['number'],
					'email'=>$_POST['email'],                
					'city'=>$_POST['city'],
					'services'=>$option_values,
					'payment_status'=>'Pending',
					'status'=>1,
					'source'=>1,
					'added_on'=> date('Y-m-d H:i:s'),
					'last_activity'=> date('Y-m-d H:i:s')
				];
				$this->db->insert('shopacttbl',$data1);

				$services = $this->db->select('servicesName')->where_in('servicesTblId', $_POST['service'])->get('services_tbl')->result_array();
				echo "<pre>";
				print_r($services);
				// exit();
				foreach($services as $ser) {
					$message .= $ser['servicesName'] . ', ';
				}
				
				$data = array(
					'name' => $_POST['name'],
					'phone' => $_POST['number'],
					'email' => $_POST['email'],
					'other_fields' => array(
						'Services' => $message ? $message : 'No Service Selected'
					)
				);

				$curl = curl_init();

				curl_setopt_array($curl, array(
					CURLOPT_URL => 'https://www.privyr.com/api/v1/incoming-leads/0vZfjMQw/Lo5ikUXX#generic-webhook',
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_ENCODING => '',
					CURLOPT_MAXREDIRS => 10,
					CURLOPT_TIMEOUT => 0,
					CURLOPT_FOLLOWLOCATION => true,
					CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					CURLOPT_CUSTOMREQUEST => 'POST',
					CURLOPT_POSTFIELDS => json_encode($data),
					CURLOPT_HTTPHEADER => array(
						'Content-Type: application/json'
					),
				));

				$response = curl_exec($curl);
				curl_close($curl);
				// echo $response;
				// exit();

				$this->load->library('email');
				$this->email->set_mailtype("html");
				$this->email->from('info@bizregistro.com', 'bizregistro');
				$this->email->to('kadukar.prashant2@gmail.com,info@bizregistro.com');
				// $this->email->to('suhasborkar80@gmail.com');
				// $this->email->cc('another@another-example.com');
				// $this->email->bcc('suhasborkar80@gmail.com');
				$this->email->subject('New Lead From Bizregistro');
				$this->email->message('Name=' .$_POST['name'].'<br>'.'Contact='.$_POST['number'].'<br>'.'Services='.$message.'<br>'.'Business Details='.$_POST['aaplavyavsay'].'<br>'.'Licence Date='.$_POST['licenceDate']);
				$hello = $this->email->send();
				$wmsg = $this->sendWhatsMsgImg($_POST['name'],$_POST['number']);
				// print_r($wmsg);
				// exit();
				header('location:https://bizregistro.com/thank-you/');
			}else{
				if(!$_POST['name'])
				{
					echo  "Enter Your Name <br>";
				}
				if(!$_POST['number'])
				{
					echo  "Enter Your Mobile Number <br>";
				}
				// if(!$_POST['email'])
				// {
				// 	echo  "Enter Your E-mail<br>";
				// }
				if(!$option_values)
				{
					echo  "Select Any Service";
				}
				echo "<a href=".$_SERVER['HTTP_REFERER'].">Go Back</a>";
			}
		}
    }

	private function sendWhatsMsg($name,$phone){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://apihub.msg24x7.com/getInteractedCustomerDetail/sendapicampaign',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{  "apiKey":"LLBBtt7wgvIdme4sIf1encUkGXXnxupXlEm4BmmwHEd0iQGEwAbma97crI2BGlk4dmIfIWizMh4MXuou5UZrInff0jNjSHknpfadV-UKbk1o",
                "campaignName": "default_msg",
                "destination": "'.$phone.'",
                "templateParams": [
                "'.$name.'"
                ]}',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;
    }

	private function sendWhatsMsgImg($name,$phone){
        $data = [
            "apiKey" => "LLBBtt7wgvIdme4sIf1encUkGXXnxupXlEm4BmmwHEd0iQGEwAbma97crI2BGlk4dmIfIWizMh4MXuou5UZrInff0jNjSHknpfadV-UKbk1o",
            "campaignName" => "default_msg_image_02",
            "destination" => $phone,
            "userName" => $name,
            "templateParams" => [$name],
            "source" => "Website",
            "media" => [
                "url" => "https://usageuploading-m.s3.ap-south-1.amazonaws.com/69afdbae4fd8e2cbc4c8f9af/1773305997433-Why Bizregistro_ copy.jpg.png",
                "filename" => "Biz Registro Services"
            ],
            "buttons" => [],
            "carouselCards" => [],
            "location" => new stdClass(),
            "attributes" => new stdClass(),
            "paramsFallbackValue" => [
                "FirstName" => "Sir/Ma'am"
            ]
        ];

        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://apihub.msg24x7.com/getInteractedCustomerDetail/sendapicampaign',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>json_encode($data),
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;
    }

	

}