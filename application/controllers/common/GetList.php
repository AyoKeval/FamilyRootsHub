<?php
defined('BASEPATH') or exit('No direct script access allowed');

class GetList extends MY_Controller
{
    public function get_branch_list()
    {
        $member_list = $this->db->query('SELECT fb.id AS branch_id, fb.branch_name, fm.name AS founder_name FROM tbl_family_branches fb LEFT JOIN tbl_family_members fm ON fm.id=fb.founder_id')->result_array();

        foreach ($member_list as $key => $value) {
            $member_list['' . $key . '']['founder_name'] = $member_list['' . $key . '']['founder_name'] == null ? "" : $member_list['' . $key . '']['founder_name'];
        }

        $this->responce(200, 1, 'TXN', 'member list', $member_list);
    }
    public function get_member_list()
    {
        $member_list = $this->db->query('SELECT * FROM tbl_family_members')->result_array();
        $this->responce(200, 1, 'TXN', 'member list', $member_list);
    }

    public function get_father_list()
    {
        $branch_id = $_GET['branch_id'] ?? "";
        if ($branch_id != "") {
            $father_list = $this->db->query('SELECT fm1.id AS father_id,fm1.name,fm2.name AS father_name,fm1.last_name FROM tbl_family_members fm1 LEFT JOIN tbl_family_members fm2 ON fm2.id=fm1.father_id WHERE fm1.branch_id=? ORDER BY name ASC', [$branch_id])->result_array();
        } else {
            $father_list = $this->db->query('SELECT fm1.id AS father_id,fm1.name,fm2.name AS father_name,fm1.last_name FROM tbl_family_members fm1 LEFT JOIN tbl_family_members fm2 ON fm2.id=fm1.father_id ORDER BY name ASC')->result_array();
        }
        $this->responce(200, 1, 'TXN', 'father list', $father_list);
    }

    public function get_filter_list()
    {

        $type = $_GET['type'] ?? "";
        if ($type != "") {
            if ($type == 'family') {
                $family_list = $this->db->query('SELECT id AS family_id FROM tbl_family_branches ORDER BY id ASC')->result_array();
            } else if ($type == 'founder') {
                $family_list = $this->db->query('SELECT fb.id AS family_id, fb.branch_name AS family_name, fb.founder_id AS founder_id, fm.name AS founder_name FROM tbl_family_branches fb LEFT JOIN tbl_family_members fm ON fm.id=fb.founder_id')->result_array();
            } else {
                $this->responce(400, 0, 'ERR', 'Invalid type parameter');
            }
            $this->responce(200, 1, 'TXN', 'filter list', $family_list);
        } else {
            $this->responce(400, 0, 'ERR', 'Type parameter is required');
        }
    }

    private function responce($responce_code, $status, $statuscode, $message, $data = [])
    {
        echo json_encode(['status' => $status, 'statuscode' => $statuscode, 'message' => $message, 'data' => $data]);
        exit;
    }
}
