<?php defined('BASEPATH') or exit('No direct script access allowed');


class Jwt
{


    private $secret = 'super_dev_2026';


    public function encode($payload)
    {
        $header = base64_encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
        $payload = base64_encode(json_encode($payload));
        $signature = base64_encode(hash_hmac('sha256', "$header.$payload", $this->secret, true));


        return "$header.$payload.$signature";
    }


    public function decode($token)
    {
        [$header, $payload, $signature] = explode('.', $token);
        $check = base64_encode(hash_hmac('sha256', "$header.$payload", $this->secret, true));


        if ($signature !== $check) {
            return false;
        }


        return json_decode(base64_decode($payload), true);
    }
}
