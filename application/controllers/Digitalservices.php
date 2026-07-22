<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Digitalservices extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		error_reporting(0);
        date_default_timezone_set('asia/kolkata');        
	}
 
    // public function index(){
    //     echo "hello";
    // }

    private function views($view,$data = null){
        $this->load->view('user/navbar',$data);
        $this->load->view('digitalservices/'.$view,$data);
        $this->load->view('user/footer');
    }

    public function digital_marketing(){
        $data = [
            'Title'=>'Digital Marketing Services | SEO, PPC, Social Media & Web Solutions – BizRegistro',
            'Description'=>'Elevate your business with BizRegistro\'s expert digital marketing services. We specialize in SEO, PPC, social media marketing, and web development to drive traffic and boost conversions.',
            'Keywords'=>'digital marketing services, SEO agency, PPC advertising, social media marketing, web development, online branding, lead generation, content marketing, BizRegistro digital marketing',
            'Canonical'=>current_url().'/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/Digital_Marketing_Services.webp'
        ];
        $this->views('digital_marketing',$data);
    }

    public function performance_marketing_services(){
        $data = [
            'Title'=>'Performance Marketing Services That Drive Results | BizRegistro',
            'Description'=>'Unlock scalable growth with BizRegistro’s ROI-focused performance marketing services. We specialize in Google Ads, Meta Ads, and data-driven strategies to maximize your digital impact.',
            'Keywords'=>'performance marketing, ROI marketing, digital advertising services, Google Ads agency, Meta Ads expert, programmatic marketing, lead generation, e-commerce marketing, data-driven marketing strategy, performance marketing agency',
            'Canonical'=>current_url().'/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/Digital_Marketing_Services.webp'
        ];
        $this->views('performance_marketing_services',$data);
    }

    public function seo_services_in_pune(){
        $data = [
            'Title'=>'SEO Services in Pune | BizRegistro – Boost Your Online Visibility',
            'Description'=>'Elevate your business with BizRegistro\'s expert SEO services in Pune. We specialize in on-page, off-page, technical, and local SEO to drive organic traffic and improve search engine rankings.',
            'Keywords'=>'SEO services Pune, digital marketing Pune, on-page SEO, off-page SEO, technical SEO, local SEO, SEO agency Pune, search engine optimization Pune, BizRegistro SEO',
            'Canonical'=>current_url().'/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/Digital_Marketing_Services.webp'
        ];
        $this->views('seo_services_in_pune',$data);
    }

    public function social_media_marketing_services_in_pune(){
        $data = [
            'Title'=>'Social Media Marketing Services in Pune | BizRegistro',
            'Description'=>'Elevate your brand\'s online presence with BizRegistro\'s expert social media marketing services in Pune. We specialize in strategy development, content creation, and targeted advertising to boost engagement and drive results.',
            'Keywords'=>'social media marketing Pune, digital marketing Pune, social media strategy, content creation, targeted advertising, brand engagement, online presence, social media optimization, BizRegistro social media services',
            'Canonical'=>current_url().'/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/Digital_Marketing_Services.webp'
        ];
        $this->views('social_media_marketing_services_in_pune',$data);
    }

    public function website_design_and_development_services(){
        $data = [
            'Title'=>'Website Design & Development Services | BizRegistro',
            'Description'=>'Transform your online presence with BizRegistro\'s expert website design and development services. We specialize in custom websites, e-commerce solutions, and responsive designs that drive results.',
            'Keywords'=>'website design, website development, custom websites, e-commerce solutions, responsive design, web development services, web design agency, digital solutions, BizRegistro web services',
            'Canonical'=>current_url().'/',
            'og_image'=>'https://bizregistro.com/uploads/og_image/Digital_Marketing_Services.webp'
        ];
        $this->views('website_design_and_development_services',$data);
    }

}?>