<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('is_logged_in')) {
    function is_logged_in()
    {
        $CI = &get_instance();
        if (!$CI->session->userdata('logged_in')) {
            redirect('auth');
        }
    }
}

if (!function_exists('check_role')) {
    function check_role($allowed_roles = array())
    {
        $CI = &get_instance();

        if (!$CI->session->userdata('logged_in')) {
            redirect('auth');
        }

        $user_role = $CI->session->userdata('nama_role');

        if (!in_array($user_role, $allowed_roles)) {
            show_error('Anda tidak memiliki akses ke halaman ini', 403, 'Akses Ditolak');
        }
    }
}

if (!function_exists('get_role_name')) {
    function get_role_name()
    {
        $CI = &get_instance();
        return $CI->session->userdata('nama_role');
    }
}

if (!function_exists('get_user_id')) {
    function get_user_id()
    {
        $CI = &get_instance();
        $user_id = $CI->session->userdata('user_id');

        // Pastikan return integer
        return intval($user_id);
    }
}
