<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DefaultController extends MY_Controller
{
	public function index()
	{
		$this->view_data['pageTitle'] = "Welcome to CI3 Setup";
		$this->template->load('templates/header', 'welcome_message', $this->view_data);
	}
	public function create() {}
	public function store() {}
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
