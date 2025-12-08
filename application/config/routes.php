<?php
defined('BASEPATH') or exit('No direct script access allowed');

$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// common get list routes ---------- start --------------------------------------------------
$route['get_branch_list'] = 'common/GetList/get_branch_list';
$route['get_member_list'] = 'common/GetList/get_member_list';
$route['get_father_list'] = 'common/GetList/get_father_list';
$route['get_filter_list'] = 'common/GetList/get_filter_list';
// common get list routes ---------- end --------------------------------------------------

// admin panel routes ---------- start --------------------------------------------------

// auth routes 
$route['login'] = 'auth/LoginController/index/$1';
$route['login/check'] = 'auth/LoginController/check';
$route['login/(:any)'] = 'auth/LoginController/index/$1';
$route['sign-up'] = 'auth/SignupController';
$route['sign-up/store'] = 'auth/SignupController/store';
$route['forgot-password'] = 'auth/ForgotPasswordController';

// dashboard routes
$route['dashboard'] = 'pages/DashboardController';
$route['_admin/dashboard'] = 'pages/DashboardController';

// member routes
$route['member'] = 'pages/MemberController';
$route['member/add'] = 'pages/MemberController/add';
$route['member/get'] = 'pages/MemberController/search_item';
$route['member/store'] = 'pages/MemberController/store';
$route['member/delete'] = 'pages/MemberController/delete';

// branch routes
$route['branch'] = 'pages/BranchController';
$route['branch/store'] = 'pages/BranchController/store';
$route['branch/delete/(:any)'] = 'pages/BranchController/delete/$1';
// admin panel routes ---------- end --------------------------------------------------

// user module routes ---------- start --------------------------------------------------
$route['user/member'] = 'user/MemberController';
$route['user/member/add'] = 'user/MemberController/add';
$route['user/member/get'] = 'user/MemberController/search_item';
$route['user/member/store'] = 'user/MemberController/store';
$route['user/member/delete'] = 'user/MemberController/delete';
// user module routes ---------- end --------------------------------------------------

// app api v1 routes ---------- start --------------------------------------------------
$route['appapi1/member'] = 'appapi1/MemberController';
// app api v1 routes ---------- end --------------------------------------------------

// satvara samaj web api routes ---------- start --------------------------------------------------
$route['v1/member/get'] = 'appapi1/MemberController/search_item';
// satvara samaj web api routes ---------- end --------------------------------------------------
