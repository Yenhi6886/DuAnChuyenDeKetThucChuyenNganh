<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Chỉ cho phép user đã đăng nhập và có role admin truy cập.
 */
class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (! $session->get('logged_in')) {
            return redirect()->to('/auth/login')->with('message', 'Vui lòng đăng nhập.');
        }
        if ($session->get('role') !== 'admin') {
            return redirect()->to('/')->with('message', 'Bạn không có quyền truy cập.');
        }
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}
