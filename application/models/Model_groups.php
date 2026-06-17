<?php 

class Model_groups extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	public function getGroupData($groupId = null) 
	{
		if($groupId) {
			$sql = "SELECT * FROM usergroups WHERE usergroup_id = ?";
			$query = $this->db->query($sql, array($groupId));
			return $query->row_array();
		}

		$sql = "SELECT * FROM usergroups WHERE usergroup_id != ?";
		$query = $this->db->query($sql, array(100));
		return $query->result_array();
	}

	public function create($data = '')
	{
		$create = $this->db->insert('usergroups', $data);
		return ($create == true) ? true : false;
	}

	public function edit($data, $id)
	{
		$this->db->where('usergroup_id', $id);
		$update = $this->db->update('usergroups', $data);
		return ($update == true) ? true : false;	
	}

	public function delete($id)
	{
		$this->db->where('usergroup_id', $id);
		$delete = $this->db->delete('usergroups');
		return ($delete == true) ? true : false;
	}

	public function UserExistInGroup($id)
	{
		$sql = "SELECT * FROM users WHERE usergroup_id = ?";
		$query = $this->db->query($sql, array($id));
		return ($query->num_rows() == 1) ? true : false;
	}

	public function getUserGroupByUserId($user_id) 
	{
		$sql = "SELECT * FROM usergroups 
		INNER JOIN users ON users.usergroup_id = usergroups.usergroup_id 
		WHERE users.user_id = ?";
		$query = $this->db->query($sql, array($user_id));
		$result = $query->row_array();

		return $result;

	}
}