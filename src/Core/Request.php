<?php
namespace App\Core;

class Request {
    public array $server;
    public array $get;
    public array $post;
    public string $body;
    public array $headers;
    public array $params = [];

    public function __construct(array $server, array $get, array $post, string $body, array $headers = [] ) {
        $this->server = $server;
        $this->get = $get;
        $this->post = $post;
        $this->body = $body !== ''? $body:file_get_contents('php://input');
        $this->headers = !empty($headers) ? $headers : getallheaders();
    }

    public function json(): array {
        $data = json_decode($this->body, true);
        return is_array($data) ? $data: [];
    }
    public function method(): string {
        return strtoupper($this->server['REQUEST_METHOD'] ?? 'GET');

    }

    public function path(): string {
        $uri = $this->server['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH);
        return rtrim($path, '/') ?: '/';
    }
    public function header(string $name): ?string {
        $name = strtolower($name);
        foreach($this->headers as $k => $v) {
            if(\strtolower($k)===$name) return \is_array($v) ? $v[0]: $v;
        }
        return null;
    }
}