<?php

class Model_participants extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function check_date($date,$keyword)
    {
        if ($date && $keyword) {
            $keyword ="%".$keyword."%";
            $sql = "SELECT * FROM mpesa_transactions WHERE left(TransTime,10)=? and BillRefNumber like '".$keyword."' and TransAmount>49 ";
            $query = $this->db->query($sql, array($date));
            $result = $query->num_rows();
            return ($result >= 1) ? true : false;
        }

        return false;
    }

    public function getParticipantData($date = null, $keyword = null)
    {
        $keyword ="%".$keyword."%";
        // $sql = "SELECT * FROM users WHERE user_id = ?";
        $sql = "SELECT id,TransID,MSISDN,FirstName,MiddleName,TransAmount,BusinessShortCode,TransTime,BillRefNumber FROM
			mpesa_transactions where left(TransTime,10)=?
			and BillRefNumber like '".$keyword."' and TransAmount>49;";
        $query = $this->db->query($sql, array($date));
        return $query->result_array();
    }
}
