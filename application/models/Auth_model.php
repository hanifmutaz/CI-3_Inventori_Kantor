<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth_model extends CI_Model
{

    public function get_user_by_email($email)
    {
        $sql = "
            SELECT u.USER_ID, u.NAMA, u.EMAIL, u.PASSWORD,
                u.ROLE_ID, u.STATUS_USER, r.NAMA_ROLE
            FROM USERS u
            INNER JOIN \"ROLE\" r ON u.ROLE_ID = r.ROLE_ID
            WHERE LOWER(u.EMAIL) = LOWER(?)
        ";

        return $this->db->query($sql, [$email])->row();
    }


    public function register_user($data)
    {
        // Untuk registrasi (opsional)
        $sql = "INSERT INTO USERS (USER_ID, NAMA, EMAIL, PASSWORD, ROLE_ID, STATUS_USER, CREATED_AT)
                VALUES (USER_SEQ.NEXTVAL, ?, ?, ?, ?, 'Aktif', SYSTIMESTAMP)";

        return $this->db->query($sql, array(
            $data['nama'],
            $data['email'],
            password_hash($data['password'], PASSWORD_BCRYPT),
            $data['role_id']
        ));
    }
}
