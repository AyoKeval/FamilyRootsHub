<?php
class Common_Controller extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //common code for admin and seller
    }
}
class MY_Controller extends Common_Controller
{
    function __construct()
    {
        parent::__construct();
    }
}
