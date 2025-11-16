<?php
defined('BASEPATH') or exit('No direct script access allowed');

class SignupController extends CI_Controller
{
    public function index()
    {
        $this->view_data['pageTitle'] = "Sign-up";
        $this->template->load('templates/auth', 'auth/signup_view', $this->view_data);
    }

    public function store()
    {
        $post_data = json_decode(file_get_contents('php://input'), true);

        if (!$post_data) {
            $this->responce(400, 0, 'ERR', 'Invalid JSON data.');
        }

        $required_fields  = ['username', 'firstname', 'lastname', 'phone', 'email', 'gender', 'password', 'confirmPassword'];
        $errors = [];

        foreach ($required_fields as $field) {
            if (empty($post_data[$field])) {
                $errors[$field] = ucfirst($field) . ' is required.';
            }
        }

        if (!empty($post_data['email']) && !filter_var($post_data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format.';
        }

        if (!empty($post_data['password']) && !empty($post_data['confirmPassword']) && $post_data['password'] !== $post_data['confirmPassword']) {
            $errors['checkPassword'] = 'Password and Confirm Password do not match.';
        }

        if (!empty($errors)) {
            $this->responce(422, 0, 'ERR', 'Validation data', $errors);
        }

        $this->responce(200, 1, 'TXN', 'User data saved successfully', $post_data);

        $query = $this->db->query(
            'INSERT INTO tbl_users (role_id, username, password, firstname, lastname, email, phone, gender) VALUES (?,?,?,?,?,?,?,?)',
            [3, $post_data['username'], $post_data['password'], $post_data['firstname'], $post_data['lastname'], $post_data['email'], $post_data['phone'], $post_data['gender']]
        );

        if ($this->db->affected_rows() > 0) {
            $this->responce(200, 1, 'TXN', 'User registered successfully', [
                'user_id' => $this->db->insert_id(),
                'username' => $post_data['username']
            ]);
        } else {
            $this->responce(500, 0, 'ERR', 'Failed to insert user data.');
        }
    }

    private function responce($responce_code, $status, $statuscode, $message, $data = [])
    {
        echo json_encode(['status' => $status, 'statuscode' => $statuscode, 'message' => $message, 'data' => $data]);
        exit;
    }
}
