<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog_model extends CI_Model
{
    private $cms;

    public function __construct()
    {
        parent::__construct();
        $this->cms = $this->load->database('admin', TRUE);
    }

    public function cms_db() { return $this->cms; }

    public function authenticate($email)
    {
        return $this->cms->where('email', strtolower(trim($email)))->where('status', 1)->get('cms_users')->row_array();
    }

    public function record_login($id, $success)
    {
        if ($success) {
            $this->cms->where('id', $id)->update('cms_users', array('failed_attempts'=>0, 'locked_until'=>NULL, 'last_login_at'=>date('Y-m-d H:i:s')));
            return;
        }
        $user = $this->cms->where('id', $id)->get('cms_users')->row_array();
        $attempts = ((int)$user['failed_attempts']) + 1;
        $data = array('failed_attempts'=>$attempts);
        if ($attempts >= 5) $data['locked_until'] = date('Y-m-d H:i:s', time() + 900);
        $this->cms->where('id', $id)->update('cms_users', $data);
    }

    public function counts()
    {
        $this->activate_scheduled();
        $result = array('published'=>0,'draft'=>0,'scheduled'=>0,'trash'=>0);
        foreach ($this->cms->select('status, COUNT(*) total')->group_by('status')->get('blog_posts')->result_array() as $row) $result[$row['status']] = (int)$row['total'];
        return $result;
    }

    public function admin_posts($search='', $status='')
    {
        $this->activate_scheduled();
        $this->cms->select('blog_posts.*, cms_users.name updated_by_name')->from('blog_posts')->join('cms_users','cms_users.id=blog_posts.updated_by','left');
        if ($search !== '') $this->cms->group_start()->like('title',$search)->or_like('slug',$search)->group_end();
        if (in_array($status, array('draft','scheduled','published','trash'), TRUE)) $this->cms->where('blog_posts.status',$status);
        return $this->cms->order_by('blog_posts.updated_at','DESC')->get()->result_array();
    }

    public function get($id) { return $this->cms->where('id',(int)$id)->get('blog_posts')->row_array(); }

    public function slug_exists($slug, $ignore=0)
    {
        $this->cms->where('slug',$slug);
        if ($ignore) $this->cms->where('id !=',(int)$ignore);
        return $this->cms->count_all_results('blog_posts') > 0;
    }

    public function save($data, $id=0)
    {
        if ($id) {
            $old = $this->get($id);
            if ($old) $this->cms->insert('blog_post_revisions', array('post_id'=>$id,'snapshot_json'=>json_encode($old),'created_by'=>$data['updated_by'],'created_at'=>date('Y-m-d H:i:s')));
            $this->cms->where('id',$id)->update('blog_posts',$data);
            return $id;
        }
        $this->cms->insert('blog_posts',$data);
        return (int)$this->cms->insert_id();
    }

    public function public_posts($limit=9, $offset=0)
    {
        $this->activate_scheduled();
        return $this->cms->where_in('status',array('published','scheduled'))->where('publish_at <=',date('Y-m-d H:i:s'))->order_by('publish_at','DESC')->limit($limit,$offset)->get('blog_posts')->result_array();
    }

    public function public_count()
    {
        $this->activate_scheduled();
        return $this->cms->where_in('status',array('published','scheduled'))->where('publish_at <=',date('Y-m-d H:i:s'))->count_all_results('blog_posts');
    }

    public function public_by_slug($slug)
    {
        $this->activate_scheduled();
        return $this->cms->where('slug',$slug)->where_in('status',array('published','scheduled'))->where('publish_at <=',date('Y-m-d H:i:s'))->get('blog_posts')->row_array();
    }

    public function related_posts($post_id, $limit=3)
    {
        $this->activate_scheduled();
        return $this->cms->where('id !=',(int)$post_id)->where('status','published')->where('publish_at <=',date('Y-m-d H:i:s'))->order_by('publish_at','DESC')->limit((int)$limit)->get('blog_posts')->result_array();
    }

    public function adjacent_posts($post)
    {
        $this->activate_scheduled();
        $previous=$this->cms->where('status','published')->where('publish_at <',$post['publish_at'])->order_by('publish_at','DESC')->limit(1)->get('blog_posts')->row_array();
        $next=$this->cms->where('status','published')->where('publish_at >',$post['publish_at'])->order_by('publish_at','ASC')->limit(1)->get('blog_posts')->row_array();
        return array('previous'=>$previous,'next'=>$next);
    }

    public function preview_by_slug($slug,$token)
    {
        return $this->cms->where('slug',$slug)->where('preview_token',$token)->where('status !=','trash')->get('blog_posts')->row_array();
    }

    public function media($limit=100) { return $this->cms->order_by('created_at','DESC')->limit($limit)->get('blog_media')->result_array(); }
    public function add_media($data) { $this->cms->insert('blog_media',$data); return $this->cms->insert_id(); }
    public function users() { return $this->cms->select('id,name,email,role,status,last_login_at,created_at')->order_by('name')->get('cms_users')->result_array(); }
    public function revisions($post_id) { return $this->cms->select('blog_post_revisions.*,cms_users.name user_name')->join('cms_users','cms_users.id=blog_post_revisions.created_by','left')->where('post_id',(int)$post_id)->order_by('created_at','DESC')->get('blog_post_revisions')->result_array(); }
    public function revision($id) { return $this->cms->where('id',(int)$id)->get('blog_post_revisions')->row_array(); }
    private function activate_scheduled() { $this->cms->where('status','scheduled')->where('publish_at <=',date('Y-m-d H:i:s'))->update('blog_posts',array('status'=>'published')); }
}
