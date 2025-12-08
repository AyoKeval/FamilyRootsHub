<?php
defined('BASEPATH') or exit('No direct script access allowed');

class BranchController extends MY_Controller
{
	private $user_id;
	function __construct()
	{
		parent::__construct();
		$this->user_id = 1;
	}

	public function index()
	{

		$brenches_data = $this->db->query('SELECT 
			b.*, 
			f.name AS founder_name
		FROM tbl_family_branches b 
		LEFT JOIN tbl_family_members f ON f.id = b.founder_id
	  	', []);

		$this->view_data['items'] = $brenches_data->result_array();
		$this->view_data['pageTitle'] = "Welcome to CI3 Setup";
		$this->template->load('templates/header', 'pages/branch/index_view', $this->view_data);
	}
	// public function create() {}
	public function store()
	{
		$post = json_decode(file_get_contents('php://input'), true);

		if ($post['item_id'] != "0") {

			$query = $this->db->query('UPDATE tbl_family_branches SET branch_name=?, founder_id=?, description=? WHERE id=?', [$post['item_name'], $post['item_founder'], $post['item_description'], $post['item_id']]);

			if ($query) {
				$this->responce(200, '1', 'TXN', 'Branch updated successfully');
			} else {
				$this->responce(200, '0', 'ERR', 'Failed to update branch');
			}
		} else {
			$token = bin2hex(random_bytes(16));
			// insert
			$query = $this->db->query('INSERT INTO tbl_family_branches (branch_name, founder_id, token, description) VALUES (?,?,?,?)', [$post['item_name'], $post['item_founder'], $token, $post['item_description']]);

			if ($query) {
				$this->responce(200, '1', 'TXN', 'Branch added successfully');
			} else {
				$this->responce(200, '0', 'ERR', 'Failed to add branch');
			}
		}
	}
	public function show() {}
	public function edit() {}
	public function update() {}
	public function destroy() {}

	private function responce($responce_code, $status, $statuscode, $message, $data = [])
	{
		echo json_encode(['status' => $status, 'statuscode' => $statuscode, 'message' => $message, 'data' => $data]);
		exit;
	}
}
