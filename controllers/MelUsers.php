<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MelUsers extends CI_Controller {
    public function __construct(){
        parent::__construct();
        $this->load->model('MelUserModel');
        $this->load->library('session');

        // Only operators (1) or admins (optional 4) can manage MEL users
        if (!in_array($this->session->userdata('accounttype'),[1,4])){
            show_error('Unauthorized',403);
        }
    }

    public function index(){
        $operator_id = $this->session->userdata('operator');
        $data['users'] = $this->MelUserModel->get_all_by_operator($operator_id);
        $this->load->view('mel_users/list',$data);
    }

    public function create(){
        $this->load->view('mel_users/form',['user'=>null,'action'=>'create']);
    }

    public function store(){
        $p = $this->input->post();
        if (empty($p['username'])||empty($p['password_plain'])){
            $this->session->set_flashdata('error','Fill required fields.');
            redirect('melusers/create');
        }
        $p['operator'] = $this->session->userdata('operator');
        $p['accounttype'] = 3; // MEL Manager
        $this->MelUserModel->create($p);
        $this->session->set_flashdata('success','MEL Manager created.');
        redirect('melusers');
    }

    public function edit($id){
        $user = $this->MelUserModel->get($id);
        if (!$user) show_404();
        $this->load->view('mel_users/form',['user'=>$user,'action'=>'edit']);
    }

    public function update($id){
        $p = $this->input->post();
        $p['accounttype']=3;
        $this->MelUserModel->update($id,$p);
        $this->session->set_flashdata('success','Updated.');
        redirect('melusers');
    }

    public function delete($id){
        $this->MelUserModel->delete($id);
        $this->session->set_flashdata('success','Deleted.');
        redirect('melusers');
    }
}
