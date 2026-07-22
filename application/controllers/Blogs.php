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

    private function inner_html($node)
    {
        $html=''; foreach($node->childNodes as $child) $html.=$node->ownerDocument->saveHTML($child); return $html;
    }

    private function build_article($post)
    {
        $html=$post['content_html'];
        if(!empty($post['legacy_layout'])) {
            $legacy=new DOMDocument('1.0','UTF-8'); libxml_use_internal_errors(TRUE);
            $legacy->loadHTML('<?xml encoding="utf-8" ?>'.$html,LIBXML_HTML_NOIMPLIED|LIBXML_HTML_NODEFDTD);
            $xpath=new DOMXPath($legacy); $nodes=$xpath->query("//*[contains(concat(' ',normalize-space(@class),' '),' post-details-meta ')]");
            if($nodes->length) $html=$this->inner_html($nodes->item(0)); libxml_clear_errors();
        }
        $doc=new DOMDocument('1.0','UTF-8'); libxml_use_internal_errors(TRUE); $doc->loadHTML('<?xml encoding="utf-8" ?><div>'.$html.'</div>',LIBXML_HTML_NOIMPLIED|LIBXML_HTML_NODEFDTD);
        $root=$doc->getElementsByTagName('div')->item(0); $xpath=new DOMXPath($doc); $manual=preg_split('/\r\n|\r|\n/',isset($post['toc_text'])?$post['toc_text']:''); $manual=array_values(array_filter(array_map('trim',$manual),'strlen'));
        $toc=array(); $used=array(); $index=0;
        foreach($xpath->query('//h2 | //h3') as $heading) {
            $headingText=trim(preg_replace('/\s+/',' ',$heading->textContent)); if($headingText==='')continue;
            $base=$heading->getAttribute('id')?:url_title(convert_accented_characters($headingText),'dash',TRUE); if(!$base)$base='section-'.($index+1);
            $used[$base]=isset($used[$base])?$used[$base]+1:1; $id=$used[$base]>1?$base.'-'.$used[$base]:$base; $heading->setAttribute('id',$id); $heading->setAttribute('class',trim($heading->getAttribute('class').' blog-anchor-heading'));
            $toc[]=array('id'=>$id,'label'=>isset($manual[$index])?$manual[$index]:$headingText,'level'=>strtolower($heading->tagName)); $index++;
        }
        $clean=$root?$this->inner_html($root):$html; libxml_clear_errors(); $words=str_word_count(strip_tags(html_entity_decode($clean,ENT_QUOTES,'UTF-8')));
        $faqs=json_decode(isset($post['faq_json'])?$post['faq_json']:'[]',TRUE); if(!is_array($faqs))$faqs=array();
        if($faqs) $toc[]=array('id'=>'frequently-asked-questions','label'=>'Frequently Asked Questions','level'=>'h2');
        return array('html'=>$clean,'toc'=>$toc,'faqs'=>$faqs,'reading_time'=>max(1,(int)ceil($words/200)));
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
        $article=$this->build_article($post); $related=$this->Blog_model->related_posts($post['id'],3); foreach($related as &$item)$item['reading_time']=$this->build_article($item)['reading_time']; unset($item);
        $data=array('post'=>$post,'article'=>$article,'related_posts'=>$related,'adjacent'=>$this->Blog_model->adjacent_posts($post),'is_preview'=>(bool)$token,'Title'=>$post['seo_title']?:$post['title'],'Description'=>$post['seo_description']?:$post['excerpt'],'Keywords'=>$post['seo_keywords'],'Canonical'=>base_url('blogs/'.$post['slug'].'/'),'og_image'=>$post['og_image']?:($post['cover_image']?:base_url('uploads/og_image/facebook_banner_image.webp')));
        $this->layout('user/blogs/show',$data);
    }
}
