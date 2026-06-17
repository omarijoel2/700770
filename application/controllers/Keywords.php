<?php

class Keywords extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->not_logged_in();
        
        $this->data['title'] = 'Keywords';
        $this->load->model('model_keywords');
    }

    
    public function index()
    {
        if(!in_array('viewKeyword', $this->permission)) {
        	redirect('dashboard', 'refresh');
        }

        $keyword_data = $this->model_keywords->getKeywordData();

        $result = array();
        foreach ($keyword_data as $k => $v) {
            $result[$k]['keyword_info'] = $v;
        }

        $this->data['keyword_data'] = $result;

        $this->render_template('keywords', $this->data);
    }

    public function create()
    {
        if(!in_array('createKeyword', $this->permission)) {
        	redirect('dashboard', 'refresh');
        }

        $this->form_validation->set_rules('name', 'Keyword', 'trim|required|is_unique[keywords.name]');
        $this->form_validation->set_rules('status', 'Keyword Status', 'required');

        if ($this->form_validation->run() == true) {
            // true case

            $data = array(
                'name' => $this->input->post('name'),
                'status' => $this->input->post('status'),
                'created_at' => date('Y-m-d h:i:s'),
                'updated_at' => date('Y-m-d h:i:s')
            );

            $create = $this->model_keywords->create($data);
            if ($create == true) {
                $this->session->set_flashdata('success', 'Keyword successfully created');
                redirect('keywords', 'refresh');
            } else {
                $this->session->set_flashdata('errors', 'Error occurred!!');
                redirect('keywords/create', 'refresh');
            }
        } else {
            // false case
            $this->render_template('create_keyword', $this->data);
        }
    }

    public function edit($id = null)
    {
        if(!in_array('updateKeyword', $this->permission)) {
        	redirect('dashboard', 'refresh');
        }

        if ($id) {
            $this->form_validation->set_rules('name', 'Keyword', 'trim|required');
            $this->form_validation->set_rules('status', 'Keyword Status', 'required');


            if ($this->form_validation->run() == true) {
                // true case
                $data = array(
                    'name' => $this->input->post('name'),
                    'status' => $this->input->post('status'),
                    'updated_at' => date('Y-m-d h:i:s'),
                );

                $update = $this->model_keywords->edit($data, $id);
                if ($update == true) {
                    $this->session->set_flashdata('success', 'Keyword successfully updated');
                    redirect('keywords/', 'refresh');
                } else {
                    $this->session->set_flashdata('errors', 'Error occurred!!');
                    redirect('keywords/edit/'.$id, 'refresh');
                }
            } else {
                // false case
                $keyword_data = $this->model_keywords->getKeywordData($id);

                $this->data['keyword_data'] = $keyword_data;

                $this->render_template('edit_keyword', $this->data);
            }
        }
    }

    public function delete($id)
    {
        if (!in_array('deleteKeyword', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

        if ($id) {
            $keyword_data = $this->model_keywords->getKeywordData($id);
            if ($this->input->post('confirm')) {
                $delete = $this->model_keywords->delete($id);
                if ($delete == true) {
                    $this->session->set_flashdata('success', 'Keyword successfully deleted');
                    redirect('keywords/', 'refresh');
                } else {
                    $this->session->set_flashdata('error', 'Error occurred!!');
                    redirect('keywords/delete/'.$id, 'refresh');
                }
            } else {
                $this->data['id'] = $id;
                $this->data['keyword_data'] = $keyword_data;
                $this->render_template('delete_keyword', $this->data);
            }
        }
    }

    
}
