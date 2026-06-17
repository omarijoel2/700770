<?php

class Model_winners extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function check_date($date, $keyword)
    {
        if ($keyword) {
            $keyword ="%".$keyword."%";
            $sql = "SELECT * FROM winners WHERE left(TransTime,10)=? and BillRefNumber like '".$keyword."' and TransAmount>49 ";
            $query = $this->db->query($sql, array($date));
            $result = $query->num_rows();
            return ($result >= 1) ? true : false;
        } elseif ($date) {
        }

        return false;
    }

    public function getParticipantData($date = null, $keyword = null)
    {
        $keyword ="%".$keyword."%";
        
        $sql = "SELECT * FROM mpesa_transactions where left(TransTime,10)=? and BillRefNumber like '".$keyword."' and TransAmount>49 ORDER BY RAND() LIMIT 1;";
        $query = $this->db->query($sql, array($date));
        return $query->result_array();
        
    }

    public function getWinnersData($date = null, $keyword = null)
    {
        $keyword ="%".$keyword."%";
        
        $sql = "SELECT * FROM winners where left(TransTime,10)=? and BillRefNumber like '".$keyword."' ;";
        $query = $this->db->query($sql, array($date));
        return $query->result_array();
        
    }

    public function create_winner($data = ''){
        if($data) {
			$create = $this->db->insert('winners', $data);

			$user_id = $this->db->insert_id();

			return ($create == true) ? true : false;
		}
    }

    public function retrieve_winner($date = null, $keyword = null)
    {
        $keyword ="%".$keyword."%";
        $sql="SELECT * FROM mpesa_transactions where left(TransTime,10)='".$date."'
		and BillRefNumber like '".$keyword."' and TransAmount>49 ORDER BY RAND() LIMIT 1;";
        $query = $this->db->query($sql, array($date));
        return $query->result_array();
    }
}
