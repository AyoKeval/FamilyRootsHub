<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MemberController extends MY_Controller
{
	private $user_id;
	function __construct()
	{
		parent::__construct();
		$this->user_id = 1;
	}
	public function index()
	{
		$this->view_data['pageTitle'] = "Family Members List";
		$this->template->load('templates/header', 'pages/member_list_view', $this->view_data);
	}

	public function search_item()
	{
		$page = (int)$_POST['page'];
		$limit = (int)$_POST['limit'];
		$offset = ($page - 1) * $limit;

		$item_to_search = isset($_POST['search_item']) ? trim($_POST['search_item']) : '';

		// Build the query based on search parameter
		if (!empty($item_to_search)) {
			$search_param = "%$item_to_search%";
			// Get total count for pagination
			$count_query = $this->db->query(
				'SELECT COUNT(*) as total 
                FROM tbl_users u 
                LEFT JOIN tbl_doctor d ON d.doc_id = u.user_id 
                WHERE d.firstname LIKE ? OR d.lastname LIKE ? OR d.doc_id LIKE ? OR d.degree LIKE ? AND u.usertype_name=? AND u.is_del=?',
				[$search_param, "doctor", "no"]
			);
			$_total_records = $count_query->row()->total;

			// Get paginated results
			$get_item = $this->db->query(
				'SELECT 
                u.user_id, u.avatar, u.appointment_enable, u.status, u.parentid, u.emailid, u.mobile_no, u.birthdate, u.gender, u.state_id, u.city_id, u.pincode, u.address,
                d.doc_id, d.doc_info_id, d.firstname, d.lastname, d.degree, d.specialization_id, d.specialization_name, d.experience, d.description,
                (SELECT GROUP_CONCAT(name SEPARATOR ", ") FROM tbl_degree WHERE FIND_IN_SET(id, d.degree)) AS degree_name, 
                s.state_name, c.city_name
                FROM tbl_users u 
                LEFT JOIN tbl_doctor d ON d.doc_id = u.user_id 
                LEFT JOIN tbl_state s ON s.state_id = u.state_id
                LEFT JOIN tbl_city c ON c.city_id = u.city_id
                WHERE u.usertype_name=? AND is_del=?
                ORDER BY d.firstname ASC LIMIT ?,?',
				["doctor", "no", $offset, $limit]
			);
		} else {
			// Get total count without search
			$count_query = $this->db->query('SELECT COUNT(*) as total FROM tbl_family_branches');
			$_total_records = $count_query->row()->total;

			// Get all results paginated
			$get_item = $this->db->query('SELECT 
				fb.*, fm.name AS founder_name, fm.profile_image AS founder_image
				FROM tbl_family_branches fb
				LEFT JOIN tbl_family_members fm ON fm.id = fb.founder_id
				LIMIT ?, ?
			', [$offset, $limit]);
		}

		$member_list = $get_item->result_array();

		foreach ($member_list as $key => $member) {
			$main_member_id = $member['id'];
			$members_query = $this->db->query('SELECT * FROM tbl_family_members WHERE branch_id=?', [$main_member_id]);

			// print_r($members_query->result_array());

			$member_list[$key]['member_list'] = $members_query->result_array();
		}
		// print_r($member_list);
		// exit;

		// Calculate pagination info
		$total_pages = ceil($_total_records / $limit);

		// Build manual pagination HTML
		$pagination = $this->build_pagination($page, $total_pages);

		echo json_encode([
			"total_items" => $_total_records,
			"total_pages" => $total_pages,
			"current_page" => $page,
			"items_row" => $member_list,
			'pagination' => $pagination
		]);
		exit;
	}

	private function build_pagination($current_page, $total_pages)
	{
		if ($total_pages <= 1) {
			return '';
		}

		$html = '<div><nav><ul class="pagination mb-0 justify-content-center justify-content-md-end">';

		// First page
		if ($current_page > 1) {
			$html .= '<li class="page-item"><a href="javascript:void(0);" class="page-link rounded pagination-link" data-page="1"><<</a></li>';
			$html .= '<li class="page-item"><a href="javascript:void(0);" class="page-link rounded pagination-link" data-page="' . ($current_page - 1) . '"><</a></li>';
		}

		// Page numbers
		$start = max(1, $current_page - 2);
		$end = min($total_pages, $current_page + 2);

		for ($i = $start; $i <= $end; $i++) {
			if ($i == $current_page) {
				$html .= '<li class="page-item active"><span class="page-link rounded">' . $i . '</span></li>';
			} else {
				$html .= '<li class="page-item"><a href="javascript:void(0);" class="page-link rounded pagination-link" data-page="' . $i . '">' . $i . '</a></li>';
			}
		}

		// Last page
		if ($current_page < $total_pages) {
			$html .= '<li class="page-item"><a href="javascript:void(0);" class="page-link rounded pagination-link" data-page="' . ($current_page + 1) . '">></a></li>';
			$html .= '<li class="page-item"><a href="javascript:void(0);" class="page-link rounded pagination-link" data-page="' . $total_pages . '">>></a></li>';
		}

		$html .= '</ul></nav></div>';

		return $html;
	}

	public function status()
	{
		$date = date("Y-m-d H:i:s");

		if ($_GET['id'] && $_GET['status'] && $_GET['id'] != "" && $_GET['status'] != "") {

			$query = $this->db->query('UPDATE tbl_users SET status=?, edit_date=? WHERE user_id=?', [$_GET['status'], $date, $_GET['id']]);

			if ($query) {
				echo json_encode(["status" => 1, "statuscode" => "TXN", "message" => "Member status was updated successfully"]);
				exit;
			} else {
				echo json_encode(["status" => 0, "statuscode" => "ERR", "message" => "Member status was not updated. Please try again."]);
				exit;
			}
		} else {
			echo json_encode(["status" => 0, "statuscode" => "ERR", "message" => "Member id or status not found!"]);
			exit;
		}
	}

	public function store()
	{
		// print_r($_POST);
		// exit;
		if ($_POST['image_change'] == 'yes') {
			$upload_dir = 'uploads/family/member/';
			$result = $this->store_image($_FILES, $upload_dir);
			if (!$result['success']) {
				echo json_encode(["status" => 0, "statuscode" => "ERR", "message" => "Error: " . $result['message']]);
				exit;
			}
			$image_path = $result['path'];
		} else {
			$image_path = "";
		}

		if ($_POST['id'] != 0) {

			// Base fields for update
			$fields = "user_id=?, branch_id=?, name=?, last_name=?, relationship=?, mobile_no=?, email=?, gender=?, dob=?, study=?, marital_status=?, spouse=?, marriage_date=?, divorce_date=?, profession=?, blood_group=?, address=?, description=?";

			// Matching values array
			$values = [$this->user_id, $_POST['branch_id'], $_POST['name'], $_POST['last_name'], $_POST['relationship'], $_POST['mobile_no'], $_POST['email'], $_POST['gender'], $_POST['dob'], $_POST['study'], $_POST['marital_status'], $_POST['spouse'], $_POST['marriage_date'], $_POST['divorce_date'], $_POST['profession'], $_POST['blood_group'], $_POST['address'], $_POST['description']];


			if ($image_path != "") {
				// If image is updated, include it in the fields and values
				$fields .= ", profile_image=?";
				$values[] = $image_path;
			}

			// Add WHERE clause ID
			$values[] = $_POST['id'];

			// Execute the update query
			$query = $this->db->query("UPDATE tbl_family_members SET {$fields} WHERE id=?", $values);

			if ($query) {
				echo json_encode(["status" => 1, "statuscode" => "TXN", "message" => "Member was updated successfully"]);
			} else {
				echo json_encode(["status" => 0, "statuscode" => "ERR", "message" => "Member was not updated. Please try again."]);
			}
			exit;
		} else {
			$fields = 'user_id, branch_id, name, last_name, relationship, mobile_no, email, gender, dob, study, marital_status, spouse, marriage_date, divorce_date, profession, blood_group, address, description, profile_image';
			$comaa = str_repeat('?,', substr_count($fields, ',')) . '?';

			$values = [$this->user_id, $_POST['branch_id'], $_POST['name'], $_POST['last_name'], $_POST['relationship'], $_POST['mobile_no'], $_POST['email'], $_POST['gender'], $_POST['dob'], $_POST['study'], $_POST['marital_status'], $_POST['spouse'], $_POST['marriage_date'], $_POST['divorce_date'], $_POST['profession'], $_POST['blood_group'], $_POST['address'], $_POST['description'], $image_path];

			$query = $this->db->query("INSERT INTO tbl_family_members ($fields) VALUES ($comaa)", $values);

			if ($query) {
				echo json_encode(["status" => 1, "statuscode" => "TXN", "message" => "Member was added successfully"]);
				exit;
			} else {
				echo json_encode(["status" => 0, "statuscode" => "ERR", "message" => "Member was not added. Please try again."]);
				exit;
			}
		}
	}

	private function store_image($files, $upload_dir = "uploads/other")
	{
		$response = [
			'success' => false,
			'message' => '',
			'path' => null
		];

		if (!isset($files['image']) || $files['image']['error'] != 0) {
			$response['message'] = 'No file uploaded or upload error.';
			return $response;
		}

		// Create directory if it doesn't exist
		if (!is_dir($upload_dir)) {
			if (!mkdir($upload_dir, 0755, true)) {
				$response['message'] = 'Failed to create upload directory.';
				return $response;
			}
		}

		// Validate file type
		$allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
		if (!in_array($files['image']['type'], $allowed_types)) {
			$response['message'] = 'Invalid file type. Allowed: JPG, PNG, GIF.';
			return $response;
		}

		// Validate file size (5MB max)
		$max_size = 5 * 1024 * 1024;
		if ($files['image']['size'] > $max_size) {
			$response['message'] = 'File too large. Max size is 5MB.';
			return $response;
		}

		// Generate unique name and path
		$file_extension = pathinfo($files['image']['name'], PATHINFO_EXTENSION);
		$file_name = time() . '_' . uniqid() . '.' . $file_extension;
		$target_path = rtrim($upload_dir, '/') . '/' . $file_name;

		// Move the uploaded file
		if (!move_uploaded_file($files['image']['tmp_name'], $target_path)) {
			$response['message'] = 'File upload failed.';
			return $response;
		}

		// Success
		$response['success'] = true;
		$response['message'] = 'File uploaded successfully.';
		$response['path'] = $target_path;
		return $response;
	}


	public function delete()
	{
		if ($_GET['id']) {

			$delete_user = $this->db->query('UPDATE tbl_users SET is_del=? WHERE user_id=?', ["yes", $_GET['id']]);
			if ($delete_user) {
				echo json_encode(["status" => 1, "statuscode" => "TXN", "message" => "Member was deleted successfully"]);
				exit;
			} else {
				echo json_encode(["status" => 0, "statuscode" => "ERR", "message" => "Member was not deleted. Please try again."]);
				exit;
			}
		} else {
			echo json_encode(["status" => 0, "statuscode" => "ERR", "message" => "Member id not found. Please try again."]);
			exit;
		}
	}
}
