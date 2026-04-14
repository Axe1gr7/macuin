<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiService
{
    protected $baseUrl;
    protected $user;
    protected $pass;

    public function __construct()
    {
        $this->baseUrl = env('API_URL', 'http://api_fastapi:8001/v1');
        $this->user = env('MASTER_USER', 'user_macuin');
        $this->pass = env('MASTER_PASSWORD', 'password_macuin');
    }

    public function get($endpoint)
    {
        return Http::withBasicAuth($this->user, $this->pass)->get("{$this->baseUrl}/{$endpoint}");
    }

    public function post($endpoint, $data)
    {
        return Http::withBasicAuth($this->user, $this->pass)->post("{$this->baseUrl}/{$endpoint}", $data);
    }

    public function put($endpoint, $data)
    {
        return Http::withBasicAuth($this->user, $this->pass)->put("{$this->baseUrl}/{$endpoint}", $data);
    }

    public function delete($endpoint)
    {
        return Http::withBasicAuth($this->user, $this->pass)->delete("{$this->baseUrl}/{$endpoint}");
    }
}