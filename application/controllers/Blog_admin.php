<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog_admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Blog_model');
        $this->load->helper(array('url','form','text'));
    }

    private function user() { return $this->session->userdata('cms_user'); }
    private function require_login() { if (!$this->user()) redirect('blog-admin/login'); }
    private function require_admin() { $this->require_login(); if ($this->user()['role'] !== 'administrator') show_error('Administrator access required',403); }
    private function csrf_token()
    {
        $token = $this->session->userdata('cms_csrf');
        if (!$token) { $token = bin2hex(random_bytes(32)); $this->session->set_userdata('cms_csrf',$token); }
        return $token;
    }
    private function check_csrf()
    {
        $sent = (string)$this->input->post('cms_csrf');
        if (!$sent || !hash_equals($this->csrf_token(),$sent)) show_error('Your session token expired. Refresh and try again.',403);
    }
    private function view($name,$data=array())
    {
        $data['cms_user']=$this->user(); $data['cms_csrf']=$this->csrf_token();
        $this->load->view('blog_admin/header',$data); $this->load->view('blog_admin/'.$name,$data); $this->load->view('blog_admin/footer',$data);
    }

    public function index() { $this->require_login(); $this->dashboard(); }
    public function login()
    {
        if ($this->user()) redirect('blog-admin');
        $data=array('error'=>'','cms_csrf'=>$this->csrf_token());
        if ($this->input->method(TRUE)==='POST') {
            $this->check_csrf(); $email=$this->input->post('email',TRUE); $user=$this->Blog_model->authenticate($email);
            $locked=$user && $user['locked_until'] && strtotime($user['locked_until'])>time();
            if ($user && !$locked && password_verify((string)$this->input->post('password'),$user['password_hash'])) {
                $this->Blog_model->record_login($user['id'],TRUE);
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata('cms_user',array('id'=>(int)$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']));
                redirect('blog-admin');
            }
            if ($user && !$locked) $this->Blog_model->record_login($user['id'],FALSE);
            $data['error']=$locked?'Account temporarily locked. Try again in 15 minutes.':'Invalid email or password.';
        }
        $this->load->view('blog_admin/login',$data);
    }
    public function logout() { $this->session->unset_userdata(array('cms_user','cms_csrf')); redirect('blog-admin/login'); }

    public function dashboard()
    {
        $this->require_login();
        $this->view('dashboard',array('counts'=>$this->Blog_model->counts(),'posts'=>$this->Blog_model->admin_posts((string)$this->input->get('q',TRUE),(string)$this->input->get('status',TRUE))));
    }

    public function create() { $this->require_login(); $this->view('form',array('post'=>array(),'media'=>$this->Blog_model->media())); }
    public function edit($id) { $this->require_login(); $post=$this->Blog_model->get($id); if(!$post) show_404(); $this->view('form',array('post'=>$post,'media'=>$this->Blog_model->media())); }

    private function slugify($value)
    {
        $value=strtolower(convert_accented_characters(trim($value))); $value=preg_replace('/[^a-z0-9]+/','-',$value); return trim($value,'-');
    }

    private function clean_html($html)
    {
        $allowed='<p><br><h2><h3><h4><h5><strong><b><em><i><u><s><ul><ol><li><blockquote><a><img><table><thead><tbody><tr><th><td><figure><figcaption><hr><div><span>';
        $html=strip_tags((string)$html,$allowed);
        $doc=new DOMDocument('1.0','UTF-8'); libxml_use_internal_errors(TRUE);
        $doc->loadHTML('<?xml encoding="utf-8" ?><div id="cms-root">'.$html.'</div>',LIBXML_HTML_NOIMPLIED|LIBXML_HTML_NODEFDTD);
        $attrs=array('href','src','alt','title','target','rel','class','width','height','colspan','rowspan');
        foreach ($doc->getElementsByTagName('*') as $node) {
            if (!$node->hasAttributes()) continue;
            for($i=$node->attributes->length-1;$i>=0;$i--) {
                $a=$node->attributes->item($i); if(!in_array(strtolower($a->name),$attrs,TRUE)) $node->removeAttribute($a->name);
            }
            foreach(array('href','src') as $a) if($node->hasAttribute($a) && preg_match('/^\s*(javascript|data:text\/html):/i',$node->getAttribute($a))) $node->removeAttribute($a);
            if($node->tagName==='a' && $node->getAttribute('target')==='_blank') $node->setAttribute('rel','noopener noreferrer');
        }
        $root=$doc->getElementsByTagName('div')->item(0); $out=''; if($root) foreach($root->childNodes as $child) $out.=$doc->saveHTML($child);
        libxml_clear_errors(); return $out;
    }

    private function store_post_image($field, $shape, $alt_text)
    {
        if (empty($_FILES[$field]['tmp_name']) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return NULL;
        if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('The '.$shape.' image upload failed.');
        if ($_FILES[$field]['size'] > 5 * 1024 * 1024) throw new RuntimeException('The '.$shape.' image must be 5 MB or smaller.');
        $finfo = new finfo(FILEINFO_MIME_TYPE); $mime = $finfo->file($_FILES[$field]['tmp_name']);
        $exts = array('image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp');
        if (!isset($exts[$mime])) throw new RuntimeException('The '.$shape.' image must be JPG, PNG, or WebP.');
        $size = @getimagesize($_FILES[$field]['tmp_name']);
        if (!$size || !$size[0] || !$size[1]) throw new RuntimeException('The '.$shape.' upload is not a valid image.');
        $ratio = $size[0] / $size[1];
        if ($shape === 'square' && ($ratio < 0.90 || $ratio > 1.10)) throw new RuntimeException('The cover image must be square (1:1).');
        if ($shape === 'landscape' && ($ratio < 1.40 || $ratio > 2.20)) throw new RuntimeException('The landscape image should use a wide ratio such as 16:9.');
        $name = date('YmdHis').'-'.bin2hex(random_bytes(6)).'.'.$exts[$mime]; $dir = FCPATH.'uploads/blog-media/';
        if (!is_dir($dir)) mkdir($dir,0755,TRUE);
        if (!move_uploaded_file($_FILES[$field]['tmp_name'],$dir.$name)) throw new RuntimeException('Could not store the '.$shape.' image.');
        $path = 'uploads/blog-media/'.$name;
        $this->Blog_model->add_media(array('file_name'=>$name,'original_name'=>basename($_FILES[$field]['name']),'relative_path'=>$path,'mime_type'=>$mime,'file_size'=>$_FILES[$field]['size'],'alt_text'=>$alt_text,'uploaded_by'=>$this->user()['id'],'created_at'=>date('Y-m-d H:i:s')));
        return base_url($path);
    }

    public function save()
    {
        $this->require_login(); $this->check_csrf(); $id=(int)$this->input->post('id'); $old=$id?$this->Blog_model->get($id):NULL; if($id&&!$old) show_404();
        $title=trim((string)$this->input->post('title',TRUE)); $content=$this->clean_html($this->input->post('content_html',FALSE));
        $slug=$old&&$old['first_published_at']?$old['slug']:$this->slugify($this->input->post('slug',TRUE)?:$title);
        if(!$title||!$slug||!trim(strip_tags($content))) { $this->session->set_flashdata('error','Title, URL slug, and content are required.'); redirect($id?'blog-admin/edit/'.$id:'blog-admin/create'); }
        if($this->Blog_model->slug_exists($slug,$id)) { $this->session->set_flashdata('error','That URL slug is already in use.'); redirect($id?'blog-admin/edit/'.$id:'blog-admin/create'); }
        $status=$this->input->post('status',TRUE); if(!in_array($status,array('draft','scheduled','published'),TRUE)) $status='draft';
        $publishInput=$this->input->post('publish_at',TRUE); $publishAt=$publishInput?date('Y-m-d H:i:s',strtotime($publishInput)):NULL;
        if($status==='published'&&!$publishAt) $publishAt=date('Y-m-d H:i:s');
        if($status==='scheduled'&&(!$publishAt||strtotime($publishAt)<=time())) { $this->session->set_flashdata('error','Scheduled posts need a future publication time.'); redirect($id?'blog-admin/edit/'.$id:'blog-admin/create'); }
        $excerpt=trim((string)$this->input->post('excerpt',TRUE)); if(!$excerpt) $excerpt=character_limiter(trim(preg_replace('/\s+/',' ',strip_tags($content))),180);
        $faq=array(); $questions=(array)$this->input->post('faq_question',TRUE); $answers=(array)$this->input->post('faq_answer',TRUE);
        foreach($questions as $index=>$question) { $question=trim((string)$question); $answer=trim(isset($answers[$index])?(string)$answers[$index]:''); if($question!==''&&$answer!=='') $faq[]=array('question'=>$question,'answer'=>$answer); }
        $imageAlt=trim((string)$this->input->post('image_alt',TRUE));
        try {
            $coverImage=$this->store_post_image('cover_image_file','square',$imageAlt) ?: trim((string)$this->input->post('existing_cover_image',TRUE));
            $landscapeImage=$this->store_post_image('landscape_image_file','landscape',$imageAlt) ?: trim((string)$this->input->post('existing_landscape_image',TRUE));
        } catch (RuntimeException $e) {
            $this->session->set_flashdata('error',$e->getMessage()); redirect($id?'blog-admin/edit/'.$id:'blog-admin/create'); return;
        }
        if(in_array($status,array('published','scheduled'),TRUE) && (!$coverImage || !$landscapeImage)) {
            $this->session->set_flashdata('error','A square cover image and a landscape article image are required before publishing.'); redirect($id?'blog-admin/edit/'.$id:'blog-admin/create'); return;
        }
        $now=date('Y-m-d H:i:s'); $data=array(
            'title'=>$title,'category'=>trim((string)$this->input->post('category',TRUE))?:'Business & Compliance','slug'=>$slug,'excerpt'=>$excerpt,'content_html'=>$content,
            'toc_text'=>trim((string)$this->input->post('toc_text',TRUE)),'faq_json'=>json_encode($faq,JSON_UNESCAPED_UNICODE),
            'cover_image'=>$coverImage,'og_image'=>$landscapeImage,
            'image_alt'=>$imageAlt,'author_name'=>trim((string)$this->input->post('author_name',TRUE))?:$this->user()['name'],
            'seo_title'=>trim((string)$this->input->post('seo_title',TRUE))?:$title,'seo_description'=>trim((string)$this->input->post('seo_description',TRUE))?:$excerpt,
            'seo_keywords'=>trim((string)$this->input->post('seo_keywords',TRUE)),'status'=>$status,'publish_at'=>$publishAt,
            'updated_by'=>$this->user()['id'],'updated_at'=>$now,'legacy_layout'=>0
        );
        if($status==='published'&&(!$old||!$old['first_published_at'])) $data['first_published_at']=$publishAt;
        if(!$id) { $data['created_by']=$this->user()['id']; $data['created_at']=$now; $data['preview_token']=bin2hex(random_bytes(32)); }
        $id=$this->Blog_model->save($data,$id); $this->session->set_flashdata('success','Blog saved successfully.');
        if($this->input->post('autosave')) { $this->output->set_content_type('application/json')->set_output(json_encode(array('ok'=>TRUE,'id'=>$id))); return; }
        redirect('blog-admin/edit/'.$id);
    }

    public function action($id,$action)
    {
        $this->require_login(); $this->check_csrf(); $post=$this->Blog_model->get($id); if(!$post) show_404(); $now=date('Y-m-d H:i:s');
        if($action==='trash') $data=array('status'=>'trash'); elseif($action==='restore'||$action==='unpublish') $data=array('status'=>'draft');
        elseif($action==='duplicate') { unset($post['id']); $post['title'].=' (Copy)'; $post['slug'].='-copy-'.time(); $post['status']='draft'; $post['first_published_at']=NULL; $post['publish_at']=NULL; $post['preview_token']=bin2hex(random_bytes(32)); $post['created_by']=$post['updated_by']=$this->user()['id']; $post['created_at']=$post['updated_at']=$now; $new=$this->Blog_model->save($post); redirect('blog-admin/edit/'.$new); return; }
        else show_404();
        $data['updated_by']=$this->user()['id']; $data['updated_at']=$now; $this->Blog_model->save($data,$id); redirect('blog-admin');
    }

    public function upload()
    {
        $this->require_login(); $this->check_csrf();
        if(empty($_FILES['image']['tmp_name'])||$_FILES['image']['error']!==UPLOAD_ERR_OK) show_error('Upload failed.',400);
        if($_FILES['image']['size']>5*1024*1024) show_error('Images must be 5 MB or smaller.',400);
        $finfo=new finfo(FILEINFO_MIME_TYPE); $mime=$finfo->file($_FILES['image']['tmp_name']); $exts=array('image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp');
        if(!isset($exts[$mime])) show_error('Only JPG, PNG and WebP images are allowed.',400);
        if(@getimagesize($_FILES['image']['tmp_name'])===FALSE) show_error('The uploaded file is not a valid image.',400);
        $name=date('YmdHis').'-'.bin2hex(random_bytes(6)).'.'.$exts[$mime]; $dir=FCPATH.'uploads/blog-media/'; if(!is_dir($dir)) mkdir($dir,0755,TRUE);
        if(!move_uploaded_file($_FILES['image']['tmp_name'],$dir.$name)) show_error('Could not store the image.',500);
        $path='uploads/blog-media/'.$name; $this->Blog_model->add_media(array('file_name'=>$name,'original_name'=>basename($_FILES['image']['name']),'relative_path'=>$path,'mime_type'=>$mime,'file_size'=>$_FILES['image']['size'],'alt_text'=>trim((string)$this->input->post('alt_text',TRUE)),'uploaded_by'=>$this->user()['id'],'created_at'=>date('Y-m-d H:i:s')));
        $this->session->set_flashdata('success','Image uploaded. Copy or select its URL in the editor.'); redirect($this->input->server('HTTP_REFERER')?:'blog-admin');
    }

    public function users()
    {
        $this->require_admin();
        if($this->input->method(TRUE)==='POST') { $this->check_csrf(); $name=trim($this->input->post('name',TRUE)); $email=strtolower(trim($this->input->post('email',TRUE))); $pass=(string)$this->input->post('password'); $role=$this->input->post('role',TRUE)==='administrator'?'administrator':'marketer';
            if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<10) $this->session->set_flashdata('error','Enter a valid name/email and a password of at least 10 characters.');
            elseif($this->Blog_model->authenticate($email)) $this->session->set_flashdata('error','That email already exists.');
            else { $now=date('Y-m-d H:i:s'); $this->Blog_model->cms_db()->insert('cms_users',array('name'=>$name,'email'=>$email,'password_hash'=>password_hash($pass,PASSWORD_DEFAULT),'role'=>$role,'status'=>1,'created_at'=>$now,'updated_at'=>$now)); $this->session->set_flashdata('success','CMS user created.'); }
            redirect('blog-admin/users');
        }
        $this->view('users',array('users'=>$this->Blog_model->users()));
    }

    public function account()
    {
        $this->require_login();
        if($this->input->method(TRUE)==='POST') { $this->check_csrf(); $user=$this->Blog_model->authenticate($this->user()['email']); $new=(string)$this->input->post('new_password');
            if(!$user||!password_verify((string)$this->input->post('current_password'),$user['password_hash'])) $this->session->set_flashdata('error','Current password is incorrect.');
            elseif(strlen($new)<10) $this->session->set_flashdata('error','New password must contain at least 10 characters.');
            else { $this->Blog_model->cms_db()->where('id',$user['id'])->update('cms_users',array('password_hash'=>password_hash($new,PASSWORD_DEFAULT),'updated_at'=>date('Y-m-d H:i:s'))); $this->session->set_flashdata('success','Password changed.'); }
            redirect('blog-admin/account');
        }
        $this->view('account');
    }

    public function user_action($id,$action)
    {
        $this->require_admin(); $this->check_csrf(); if((int)$id===$this->user()['id']) show_error('You cannot disable your own account.',400);
        if(!in_array($action,array('enable','disable'),TRUE)) show_404();
        $this->Blog_model->cms_db()->where('id',(int)$id)->update('cms_users',array('status'=>$action==='enable'?1:0,'updated_at'=>date('Y-m-d H:i:s'))); redirect('blog-admin/users');
    }

    public function revisions($post_id)
    {
        $this->require_login(); $post=$this->Blog_model->get($post_id); if(!$post) show_404(); $this->view('revisions',array('post'=>$post,'revisions'=>$this->Blog_model->revisions($post_id)));
    }

    public function restore_revision($post_id,$revision_id)
    {
        $this->require_login(); $this->check_csrf(); $revision=$this->Blog_model->revision($revision_id); if(!$revision||(int)$revision['post_id']!==(int)$post_id) show_404();
        $snapshot=json_decode($revision['snapshot_json'],TRUE); foreach(array('id','created_by','created_at','preview_token') as $key) unset($snapshot[$key]);
        $snapshot['updated_by']=$this->user()['id']; $snapshot['updated_at']=date('Y-m-d H:i:s'); $this->Blog_model->save($snapshot,$post_id); $this->session->set_flashdata('success','Revision restored.'); redirect('blog-admin/edit/'.$post_id);
    }
}
