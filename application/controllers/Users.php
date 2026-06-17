<?php

class Users extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->not_logged_in();
        
        $this->data['title'] = 'Users';
        $this->load->model('model_users');
        $this->load->model('model_groups');
        $this->load->model('model_keywords');
    }

    
    public function index()
    {
        if(!in_array('viewUser', $this->permission)) {
        	redirect('dashboard', 'refresh');
        }

        $user_data = $this->model_users->getUserData();

        $result = array();
        foreach ($user_data as $k => $v) {
            $result[$k]['user_info'] = $v;

            $group = $this->model_users->getUserGroup($v['user_id']);
            $result[$k]['user_group'] = $group;
        }

        $this->data['user_data'] = $result;

        $this->render_template('users', $this->data);
    }

    public function create()
    {
        if(!in_array('createUser', $this->permission)) {
        	redirect('dashboard', 'refresh');
        }

        $this->form_validation->set_rules('groups', 'Group', 'required');
        $this->form_validation->set_rules('status', 'User Status', 'required');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|min_length[3]|max_length[12]|is_unique[users.username]');
        $this->form_validation->set_rules('fname', 'First name', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[8]');
        $this->form_validation->set_rules('cpassword', 'Confirm password', 'trim|required|matches[password]');

        if ($this->form_validation->run() == true) {
            // true case
            $password = $this->password_hash($this->input->post('password'));
            $data = array(
                'usergroup_id' => $this->input->post('groups'),
                'username' => $this->input->post('username'),
                'password' => $password,
                'firstname' => $this->input->post('fname'),
                'lastname' => $this->input->post('lname'),
                'mobile' => $this->input->post('mobile'),
                'status' => $this->input->post('status'),
                'created_at' => date('Y-m-d h:i:s'),
                'updated_at' => date('Y-m-d h:i:s')
            );

            $create = $this->model_users->create($data);
            if ($create == true) {
                $this->session->set_flashdata('success', 'User successfully created');
                redirect('users', 'refresh');
            } else {
                $this->session->set_flashdata('errors', 'Error occurred!!');
                redirect('create_user', 'refresh');
            }
        } else {
            // false case
            $group_data = $this->model_groups->getGroupData();
            $this->data['group_data'] = $group_data;

            $this->render_template('create_user', $this->data);
        }
    }

    public function password_hash($pass = '')
    {
        if ($pass) {
            $password = password_hash($pass, PASSWORD_DEFAULT);
            return $password;
        }
    }


    public function edit($id = null)
    {
        if(!in_array('updateUser', $this->permission)) {
        	redirect('dashboard', 'refresh');
        }

        if ($id) {
            $this->form_validation->set_rules('groups', 'Group', 'required');
            $this->form_validation->set_rules('status', 'User Status', 'required');
            $this->form_validation->set_rules('username', 'Username', 'trim|required|min_length[3]|max_length[12]');
            $this->form_validation->set_rules('fname', 'First name', 'trim|required');


            if ($this->form_validation->run() == true) {
                // true case
                if (empty($this->input->post('password')) && empty($this->input->post('cpassword'))) {
                    $data = array(
                        'usergroup_id' => $this->input->post('groups'),
                        'username' => $this->input->post('username'),
                        'firstname' => $this->input->post('fname'),
                        'lastname' => $this->input->post('lname'),
                        'mobile' => $this->input->post('mobile'),
                        'status' => $this->input->post('status'),
                        'updated_at' => date('Y-m-d h:i:s'),
                    );

                    $update = $this->model_users->edit($data, $id);
                    if ($update == true) {
                        $this->session->set_flashdata('success', 'User successfully updated');
                        redirect('users/', 'refresh');
                    } else {
                        $this->session->set_flashdata('errors', 'Error occurred!!');
                        redirect('users/edit/'.$id, 'refresh');
                    }
                } else {
                    $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[8]');
                    $this->form_validation->set_rules('cpassword', 'Confirm password', 'trim|required|matches[password]');

                    if ($this->form_validation->run() == true) {
                        $password = $this->password_hash($this->input->post('password'));

                        $data = array(
                            'usergroup_id' => $this->input->post('groups'),
                            'username' => $this->input->post('username'),
                            'password' => $password,
                            'firstname' => $this->input->post('fname'),
                            'lastname' => $this->input->post('lname'),
                            'mobile' => $this->input->post('mobile'),
                            'status' => $this->input->post('status'),
                            'updated_at' => date('Y-m-d h:i:s'),
                        );

                        $update = $this->model_users->edit($data, $id, $this->input->post('groups'));
                        if ($update == true) {
                            $this->session->set_flashdata('success', 'User successfully updated');
                            redirect('users/', 'refresh');
                        } else {
                            $this->session->set_flashdata('errors', 'Error occurred!!');
                            redirect('users/edit/'.$id, 'refresh');
                        }
                    } else {
                        // false case
                        $user_data = $this->model_users->getUserData($id);
                        $groups = $this->model_users->getUserGroup($id);

                        $this->data['user_data'] = $user_data;
                        $this->data['user_group'] = $groups;

                        $group_data = $this->model_groups->getGroupData();
                        $this->data['group_data'] = $group_data;

                        $this->render_template('edit_user', $this->data);
                    }
                }
            } else {
                // false case
                $user_data = $this->model_users->getUserData($id);
                $groups = $this->model_users->getUserGroup($id);

                $this->data['user_data'] = $user_data;
                $this->data['user_group'] = $groups;

                $group_data = $this->model_groups->getGroupData();
                $this->data['group_data'] = $group_data;

                $this->render_template('edit_user', $this->data);
            }
        }
    }

    public function delete($id)
    {
        if (!in_array('deleteUser', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

        if ($id) {
            $user_data = $this->model_users->getUserData($id);
            if ($this->input->post('confirm')) {
                $delete = $this->model_users->delete($id);
                if ($delete == true) {
                    $this->session->set_flashdata('success', 'User successfully removed');
                    redirect('users/', 'refresh');
                } else {
                    $this->session->set_flashdata('error', 'Error occurred!!');
                    redirect('users/delete/'.$id, 'refresh');
                }
            } else {
                $this->data['id'] = $id;
                $this->data['user_data'] = $user_data;
                $this->render_template('delete_user', $this->data);
            }
        }
    }

    public function keywords($id)
    {
        if (!in_array('assignKeywords', $this->permission)) {
            redirect('dashboard', 'refresh');
        }
        if ($id) {
            $user_data = $this->model_users->getUserData($id);
            $userkeywords_data = $this->model_keywords->getUserKeywords($id);
            $keyword_data = $this->model_keywords->getKeywordData();

            if (!empty($this->input->post('keywords'))) {
                $keyword_ids = (array)$this->input->post('keywords');
                
                // $j=0;

                
                $data= array();
                $user_id = $id;
                $keyword_idss= "";

                if (count($keyword_ids) == 1) {
                    foreach ($keyword_ids as $keyword_id) {
                        $keyword_idss .= $keyword_id;
                    }
                } elseif (count($keyword_ids) > 1) {
                    foreach ($keyword_ids as $keyword_id) {
                        $keyword_idss .= $keyword_id.",";
                    }
                }
                
                if ($userkeywords_data) {
                    foreach ($userkeywords_data as $k => $v) {
                        $delete_userkeywords = $this->model_keywords->deleteUserKeyword($v['user_id']);
                        if ($delete_userkeywords) {
                            $create = $this->model_keywords->createUserKeyword($user_id, $keyword_idss);
                            if ($create == true) {
                                $this->session->set_flashdata('success', 'User Keywords successfully updated');
                                redirect('users/', 'refresh');
                            } else {
                                $this->session->set_flashdata('errors', 'Error occurred!!');
                                redirect('users/keywords/'.$id, 'refresh');
                            }
                        }
                    }
                } else {
                    $create = $this->model_keywords->createUserKeyword($user_id, $keyword_idss);
                    if ($create == true) {
                        $this->session->set_flashdata('success', 'User Keywords successfully updated');
                        redirect('users/', 'refresh');
                    } else {
                        $this->session->set_flashdata('errors', 'Error occurred!!');
                        redirect('users/keywords/'.$id, 'refresh');
                    }
                }
            } else {
                // false case
                if ($userkeywords_data) {
                    $this->data['status'] = 'update';
                } else {
                    $this->data['status'] = 'create';
                }
                $this->data['user_data'] = $user_data;
                
                $result = array();
                foreach ($keyword_data as $k => $v) {
                    $result[$k]['keyword_info'] = $v;
                }
                $this->data['keyword_data'] = $result;
                $this->data['userkeywords_data'] = $userkeywords_data;
                $this->render_template('assign_keywords', $this->data);
            }
        }
    }

    public function profile()
    {
        if (!in_array('viewProfile', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

        $user_id = $this->session->userdata('id');

        if ($user_id) {
            $this->form_validation->set_rules('username', 'Username', 'trim|required|min_length[3]|max_length[12]');
            $this->form_validation->set_rules('fname', 'First name', 'trim|required');


            if ($this->form_validation->run() == true) {
                // true case
                if (empty($this->input->post('password')) && empty($this->input->post('cpassword'))) {
                    $data = array(
                        'username' => $this->input->post('username'),
                        'firstname' => $this->input->post('fname'),
                        'lastname' => $this->input->post('lname'),
                        'mobile' => $this->input->post('mobile'),
                        'updated_at' => date('Y-m-d h:i:s'),
                    );

                    $update = $this->model_users->edit($data, $user_id);
                    if ($update == true) {
                       
                        $this->session->set_flashdata('success', 'Profile successfully updated');
                        redirect('users/profile', 'refresh');
                    } else {
                        $this->session->set_flashdata('errors', 'Error occurred!!');
                        redirect('users/profile', 'refresh');
                    }
                } else {
                    $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[8]');
                    $this->form_validation->set_rules('cpassword', 'Confirm password', 'trim|required|matches[password]');

                    if ($this->form_validation->run() == true) {
                        $password = $this->password_hash($this->input->post('password'));

                        $data = array(
                            'username' => $this->input->post('username'),
                            'password' => $password,
                            'firstname' => $this->input->post('fname'),
                            'lastname' => $this->input->post('lname'),
                            'mobile' => $this->input->post('mobile'),
                            'updated_at' => date('Y-m-d h:i:s'),
                        );

                        $update = $this->model_users->edit($data, $user_id);
                        if ($update == true) {
                            $this->session->set_flashdata('success', 'Profile successfully updated');
                            redirect('users/profile', 'refresh');
                        } else {
                            $this->session->set_flashdata('errors', 'Error occurred!!');
                            redirect('users/profile', 'refresh');
                        }
                    } else {
                        // false case
                        $user_data = $this->model_users->getUserData($user_id);
                        $this->data['user_data'] = $user_data;
                
                        $user_group = $this->model_users->getUserGroup($user_id);
                        $this->data['user_group'] = $user_group;
                
                        $this->render_template('profile', $this->data);
                    }
                }
            } else {
                // false case

                $user_data = $this->model_users->getUserData($user_id);
                $this->data['user_data'] = $user_data;
        
                $user_group = $this->model_users->getUserGroup($user_id);
                $this->data['user_group'] = $user_group;
        
                $this->render_template('profile', $this->data);
            }
        }
    }
}