<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blogs extends CI_Controller
{
    public function __construct()
    {
        parent::__construct(); $this->load->model('Blog_model'); $this->load->helper(array('url','text'));
    }

    private function layout($view,$data)
    {
        $this->load->view('user/navbar',$data); $this->load->view($view,$data); $this->load->view('user/footer',$data);
    }

    public function index()
    {
        $page=max(1,(int)$this->input->get('page')); $per=9; $total=$this->Blog_model->public_count();
        $data=array(
            'Title'=>'Business Registration & Compliance Blogs | BizRegistro',
            'Description'=>'Read expert blogs on business registration, GST, FSSAI, Udyam, Shop Act, LLP, company compliance, taxation, and startup guidance.',
            'Keywords'=>'Business registration blogs, GST blogs, FSSAI registration guide, startup compliance',
            'Canonical'=>base_url('blogs/'), 'og_image'=>base_url('uploads/og_image/facebook_banner_image.webp'),
            'posts'=>$this->Blog_model->public_posts($per,($page-1)*$per),'page'=>$page,'pages'=>(int)ceil($total/$per)
        );
        $this->layout('user/blogs/index',$data);
    }

    public function show($slug='')
    {
        $slug=trim((string)$slug); $token=(string)$this->input->get('preview',TRUE);
        $post=$token?$this->Blog_model->preview_by_slug($slug,$token):$this->Blog_model->public_by_slug($slug);
        if(!$post) show_404();
        if($token) $this->output->set_header('X-Robots-Tag: noindex, nofollow');
        $data=array('post'=>$post,'is_preview'=>(bool)$token,'Title'=>$post['seo_title']?:$post['title'],'Description'=>$post['seo_description']?:$post['excerpt'],'Keywords'=>$post['seo_keywords'],'Canonical'=>base_url('blogs/'.$post['slug'].'/'),'og_image'=>$post['og_image']?:($post['cover_image']?:base_url('uploads/og_image/facebook_banner_image.webp')));
        $this->layout('user/blogs/show',$data);
    }
}
