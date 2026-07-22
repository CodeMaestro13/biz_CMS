<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog_migrate extends CI_Controller
{
    public function setup($email='cmsadmin@bizregistro.local')
    {
        if (!$this->input->is_cli_request()) show_404();
        $this->load->model('Blog_model'); $db=$this->Blog_model->cms_db();
        $sql=file_get_contents(FCPATH.'database/blog_cms.sql');
        foreach(array_filter(array_map('trim',explode(';',$sql))) as $statement) $db->query($statement);
        $email=strtolower(trim(urldecode($email))); if(!filter_var($email,FILTER_VALIDATE_EMAIL)) { echo "Invalid email.\n"; return; }
        if($db->where('email',$email)->count_all_results('cms_users')) { echo "CMS user already exists: {$email}\n"; return; }
        $password='BrCMS-'.bin2hex(random_bytes(6)); $now=date('Y-m-d H:i:s');
        $db->insert('cms_users',array('name'=>'CMS Administrator','email'=>$email,'password_hash'=>password_hash($password,PASSWORD_DEFAULT),'role'=>'administrator','status'=>1,'created_at'=>$now,'updated_at'=>$now));
        echo "CMS administrator created.\nEmail: {$email}\nTemporary password: {$password}\nChange it after first login.\n";
    }

    public function index()
    {
        if (!$this->input->is_cli_request()) show_404();
        $this->load->model('Blog_model');
        $db=$this->Blog_model->cms_db(); $user=$db->where('role','administrator')->order_by('id')->get('cms_users')->row_array();
        if(!$user) { echo "Create a CMS administrator first.\n"; return; }
        $posts=array(
            array('slug'=>'fssai-license-new-rules-2026','view'=>'user/blogs/fssai-license-new-rules-2026','title'=>'FSSAI License New Rules 2026 Guide for Food Businesses','excerpt'=>'Learn about the new FSSAI license rules for 2026 and how they impact food businesses.','cover'=>'uploads/blog/fssai-license-new-rules-2026-cover.webp','hero'=>'uploads/blog/fssai-license-new-rules-2026.webp','date'=>'2026-07-07 09:00:00','keywords'=>'FSSAI license, new rules 2026, food business compliance, FSSAI registration'),
            array('slug'=>'licenses-required-start-business-maharashtra','view'=>'user/blogs/licenses-required-start-business-maharashtra','title'=>'Licenses Required to Start a Business in Maharashtra','excerpt'=>'Know the licenses required to start a business in Maharashtra, including GST, Shop Act, FSSAI, Udyam, trademark, IEC and company registration.','cover'=>'uploads/blog/licenses-required-start-business-maharashtra-cover.webp','hero'=>'uploads/blog/licenses-required-start-business-maharashtra.webp','date'=>'2026-07-14 09:00:00','keywords'=>'business licenses Maharashtra, Shop Act, GST, FSSAI, Udyam, trademark, IEC'),
            array('slug'=>'trademark-registration-online-brand-protection','view'=>'user/blogs/trademark-registration-online-brand-protection','title'=>'Trademark Registration Online: Why Every Brand Needs It','excerpt'=>'Trademark Registration Online helps protect your brand name, logo and identity. Know the process, documents, fees and validity.','cover'=>'uploads/blog/trademark-registration-online-brand-protection.webp','hero'=>'uploads/blog/trademark-registration-online-brand-protection-cover.webp','date'=>'2026-07-20 09:00:00','keywords'=>'Trademark Registration Online, online trademark, register brand name, logo trademark')
        );
        $categories=array('fssai-license-new-rules-2026'=>'FSSAI & Food Business','licenses-required-start-business-maharashtra'=>'Business Registration','trademark-registration-online-brand-protection'=>'Trademark & Brand Protection');
        foreach($posts as $p) {
            if($this->Blog_model->slug_exists($p['slug'])) { echo "Skipped existing: {$p['slug']}\n"; continue; }
            $now=date('Y-m-d H:i:s'); $data=array('title'=>$p['title'],'category'=>$categories[$p['slug']],'slug'=>$p['slug'],'excerpt'=>$p['excerpt'],'content_html'=>$this->load->view($p['view'],array(),TRUE),'toc_text'=>'','faq_json'=>'[]','cover_image'=>base_url($p['cover']),'og_image'=>base_url($p['hero']),'image_alt'=>$p['title'],'author_name'=>'BizRegistro Team','seo_title'=>$p['title'].' | BizRegistro','seo_description'=>$p['excerpt'],'seo_keywords'=>$p['keywords'],'status'=>'published','publish_at'=>$p['date'],'first_published_at'=>$p['date'],'preview_token'=>bin2hex(random_bytes(32)),'legacy_layout'=>1,'created_by'=>$user['id'],'updated_by'=>$user['id'],'created_at'=>$p['date'],'updated_at'=>$now);
            $this->Blog_model->save($data); echo "Imported: {$p['slug']}\n";
        }
    }
}
