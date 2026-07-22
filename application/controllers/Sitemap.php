<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Sitemap extends CI_Controller
{
    public function index()
    {
        $this->load->model('Blog_model'); $this->load->helper('url');
        $static=array('','about-us','proprietorship-registration-online','partnership-firm-registration','limited-liability-partnership','private-limited-company','startup-india-registration-online','udyam-registration','fssai-registration','shop-act-registration','trademark-registration','gst-registration','gst-filing','personal-tax-filing','iso-certification-online-service','import-export-license-registration-online','contact-us','blogs');
        $posts=$this->Blog_model->public_posts(10000,0); $this->output->set_content_type('application/xml','utf-8');
        $xml='<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach($static as $path) $xml.='<url><loc>'.htmlspecialchars(base_url($path),ENT_XML1,'UTF-8').'</loc></url>'."\n";
        foreach($posts as $p) $xml.='<url><loc>'.htmlspecialchars(base_url('blogs/'.$p['slug'].'/'),ENT_XML1,'UTF-8').'</loc><lastmod>'.date('c',strtotime($p['updated_at'])).'</lastmod></url>'."\n";
        $xml.='</urlset>'; $this->output->set_output($xml);
    }
}
