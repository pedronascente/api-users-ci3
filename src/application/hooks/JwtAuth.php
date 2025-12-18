<?php defined('BASEPATH') or exit('No direct script access allowed');

class JwtAuth
{

    private $publicRoutes = [
        'auth/login',
        ''
    ];

    public function handle()
    {
        $CI = &get_instance();

        $uri = $CI->uri->uri_string();

        if (in_array($uri, $this->publicRoutes)) {
            return;
        }

        $headers = $CI->input->request_headers();

        if (!isset($headers['Authorization'])) {
            $this->unauthorized('Token ausente');
        }

        $token = str_replace('Bearer ', '', $headers['Authorization']);

        $CI->load->library('Jwt');

        $payload = $CI->jwt->decode($token);

        if (!$payload || $payload['exp'] < time()) {
            $this->unauthorized('Token inválido ou expirado');
        }

        $CI->auth_user = $payload;
    }

    private function unauthorized($message)
    {
        $CI = &get_instance();

        $CI->output
            ->set_status_header(401)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => 401,
                'error'   => 'Unauthorized',
                'message' => $message
            ]))
            ->_display();

        exit;
    }
}
