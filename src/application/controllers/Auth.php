<?php defined('BASEPATH') or exit('No direct script access allowed');


class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // banco já vem do autoload
        header('Content-Type: application/json');
    }

    public function login()
    {
        $data = json_decode(file_get_contents('php://input'), true);


        $user = $this->db
            ->where('email', $data['email'])
            ->where('password', hash('sha256', $data['password']))
            ->get('users')
            ->row();


        if (!$user) {
            return $this->output
                ->set_status_header(401)
                ->set_output(json_encode(['error' => 'Credenciais inválidas']));
        }


        $this->load->library('Jwt');


        $token = $this->jwt->encode([
            'id' => $user->id,
            'email' => $user->email,
            'exp' => time() + 3600
        ]);


        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['token' => $token]));
    }
}
