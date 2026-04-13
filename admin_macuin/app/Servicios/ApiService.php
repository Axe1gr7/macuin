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
        $this->baseUrl = "http://localhost:8001/v1"; // Ajusta según tu IP de Docker
        $this->user = env('API_USER', 'root@admin.com');
        $this->pass = env('API_PASS', 'admin123');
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