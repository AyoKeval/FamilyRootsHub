<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LoginController extends CI_Controller
{
    public function index($username = "")
    {
        $this->view_data['pageTitle'] = "Login";
        $this->view_data['username'] = ($username != '$1') ? $username : "";
        $this->template->load('templates/auth', 'auth/login_view', $this->view_data);
    }

    public function check()
    {
        $post_data = json_decode(file_get_contents('php://input'), true);

        if (!$post_data) {
            $this->responce(400, 0, 'ERR', 'Invalid JSON data.');
        }

        $required_fields  = ['username', 'password'];
        $errors = [];

        foreach ($required_fields as $field) {
            if (empty($post_data[$field])) {
                $errors[$field] = ucfirst($field) . ' is required.';
            }
        }

        if (!empty($errors)) {
            $this->responce(422, 0, 'ERR', 'Validation data', $errors);
        }

        $query = $this->db->query('SELECT * FROM tbl_users WHERE username=? AND password=?', [$post_data['username'], $post_data['password']]);

        if ($query->num_rows() > 0) {

            $role_id = $query->row(0)->role_id;
            $user_data = [];
            if ($role_id != "") {
                $role = $this->db->query('SELECT * FROM tbl_roles WHERE role_id=?', [$role_id]);
                if ($role->num_rows() > 0) {
                    if ($role->row(0)->role_slug == 'user') {
                        $user_data['url'] = "dashboard";
                    } elseif ($role->row(0)->role_slug == 'admin' || $role->row(0)->role_slug == 'super-admin') {
                        $user_data['url'] = "_admin/dashboard";
                    }
                } else {
                    $this->responce(422, 0, 'ERR', 'Invalid user role. Please contact the administrator.', ['role' => 'Invalid user role. Please contact the administrator.']);
                }
            } else {
                $this->responce(422, 0, 'ERR', 'User role is not defined.', ['role' => 'User role is not defined.']);
            }
            $this->responce(200, 1, 'TXN', 'Success', $user_data);
        } else {
            $this->responce(200, 1, 'TXN', 'No user found', []);
        }
    }

    private function responce($responce_code, $status, $statuscode, $message, $data = [])
    {
        echo json_encode(['status' => $status, 'statuscode' => $statuscode, 'message' => $message, 'data' => $data]);
        exit;
    }
}
