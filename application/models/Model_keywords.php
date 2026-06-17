<?php

class Model_keywords extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getKeywordData($keywordId = null)
    {
        if ($keywordId) {
            $sql = "SELECT * FROM keywords WHERE keyword_id = ?";
            $query = $this->db->query($sql, array($keywordId));
            return $query->row_array();
        }

        $sql = "SELECT * FROM keywords";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function getUserKeywords($userId = null)
    {
        if ($userId) {
            if ($userId == 1) {
                $sql = "SELECT * FROM keywords";
                $query = $this->db->query($sql);
                return $query->result_array();
            } else {
                $sql = "SELECT * FROM userkeywords 
		INNER JOIN keywords ON keywords.keyword_id = userkeywords.keyword_id 
		WHERE userkeywords.user_id = ?";
                $query = $this->db->query($sql, array($userId));
                return $query->result_array();
            }
        }
    }

    public function getActiveUserKeywords($userId = null)
    {
        if ($userId) {
            if ($userId == 1) {
                $sql = "SELECT * FROM keywords";
                $query = $this->db->query($sql);
                return $query->result_array();
            } else {
                $sql = "SELECT * FROM userkeywords 
		INNER JOIN keywords ON keywords.keyword_id = userkeywords.keyword_id 
		WHERE userkeywords.user_id = ? and keywords.status='Active'";
                $query = $this->db->query($sql, array($userId));
                return $query->result_array();
            }
        }
    }

    public function createUserKeyword($user_id = null, $keyword_ids = null)
    {
        if ($user_id && $keyword_ids) {
            $keyword_ids = rtrim($keyword_ids, ", ");
            $str_arr = explode(",", $keyword_ids);
            $str_arr = array_map('trim', $str_arr);

            foreach ($str_arr as $v) {
                $data= array(
                        'user_id' => $user_id,
                        "keyword_id" => $v
                    );
                $create = $this->db->insert('userkeywords', $data);
            }
        }
        return ($create == true) ? true : false;
    }

    public function deleteUserKeyword($id)
    {
        $this->db->where('user_id', $id);
        $delete_userkeywords = $this->db->delete('userkeywords');
       
        return ($delete_userkeywords == true) ? true : false;
    }

    public function create($data = '')
    {
        $create = $this->db->insert('keywords', $data);
        return ($create == true) ? true : false;
    }

    public function edit($data = array(), $id = null)
    {
        $this->db->where('keyword_id', $id);
        $update = $this->db->update('keywords', $data);
            
        return ($update == true) ? true : false;
    }

    public function delete($id)
    {
        $this->db->where('keyword_id', $id);
        $delete_keyword = $this->db->delete('keywords');
        if ($delete_keyword) {
            $this->db->where('keyword_id', $id);
            $delete_userkeywords = $this->db->delete('userkeywords');
        }
        return ($delete_keyword == true && $delete_userkeywords == true) ? true : false;
    }
}
