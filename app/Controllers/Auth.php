<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\UserCartModel;
use App\Models\UserModel;

class Auth extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = model(UserModel::class);
    }

    /**
     * Form đăng nhập.
     */
    public function login()
    {
        if ($this->isLoggedIn()) {
            return $this->redirectByRole();
        }

        $data = [
            'title'      => 'Đăng nhập',
            'errors'     => session('errors') ?? [],
            'categories' => $this->getCategoriesForLayout(),
        ];
        $content = view('auth/login', $data);
        return view('layouts/default', array_merge($data, ['content' => $content]));
    }

    /**
     * Xử lý submit đăng nhập.
     */
    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];
        $messages = [
            'email'    => ['required' => 'Vui lòng nhập email.', 'valid_email' => 'Email không hợp lệ.'],
            'password' => ['required' => 'Vui lòng nhập mật khẩu.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $user     = $this->userModel->findByEmail($email);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('errors', ['email' => 'Email hoặc mật khẩu không đúng.']);
        }

        $this->setUserSession($user);
        return $this->redirectByRole();
    }

    /**
     * Form đăng ký.
     */
    public function register()
    {
        if ($this->isLoggedIn()) {
            return $this->redirectByRole();
        }

        $data = [
            'title'      => 'Đăng ký',
            'errors'     => session('errors') ?? [],
            'categories' => $this->getCategoriesForLayout(),
        ];
        $content = view('auth/register', $data);
        return view('layouts/default', array_merge($data, ['content' => $content]));
    }

    /**
     * Xử lý submit đăng ký.
     */
    public function attemptRegister()
    {
        $rules = [
            'full_name' => 'required|min_length[2]|max_length[128]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'password'  => 'required|min_length[6]|max_length[64]',
            'password_confirm' => 'required|matches[password]',
        ];
        $messages = [
            'full_name' => [
                'required'   => 'Vui lòng nhập họ tên.',
                'min_length' => 'Họ tên ít nhất 2 ký tự.',
                'max_length' => 'Họ tên tối đa 128 ký tự.',
            ],
            'email' => [
                'required'   => 'Vui lòng nhập email.',
                'valid_email'=> 'Email không hợp lệ.',
                'is_unique'  => 'Email này đã được sử dụng.',
            ],
            'password' => [
                'required'   => 'Vui lòng nhập mật khẩu.',
                'min_length' => 'Mật khẩu ít nhất 6 ký tự.',
                'max_length' => 'Mật khẩu tối đa 64 ký tự.',
            ],
            'password_confirm' => [
                'required' => 'Vui lòng nhập lại mật khẩu.',
                'matches'  => 'Mật khẩu nhập lại không khớp.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('old', $this->request->getPost());
        }

        $user = [
            'full_name' => $this->request->getPost('full_name'),
            'email'     => $this->request->getPost('email'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'      => 'user',
        ];

        $this->userModel->insert($user);
        $newUser = $this->userModel->findByEmail($user['email']);
        $this->setUserSession($newUser);

        return redirect()->to('/')->with('message', 'Đăng ký thành công. Chào mừng bạn!');
    }

    /**
     * Đăng xuất.
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('message', 'Bạn đã đăng xuất.');
    }

    /**
     * Lưu thông tin user vào session và nạp giỏ hàng đã lưu từ DB (nếu có).
     */
    private function setUserSession(array $user): void
    {
        $session = session();
        $session->set([
            'user_id'   => $user['id'],
            'email'     => $user['email'],
            'full_name' => $user['full_name'],
            'role'      => $user['role'],
            'logged_in' => true,
        ]);

        $savedCart = model(UserCartModel::class)->getByUserId((int) $user['id']);
        if (! empty($savedCart)) {
            $session->set('cart', $savedCart);
        }
    }

    /**
     * Kiểm tra đã đăng nhập chưa.
     */
    private function isLoggedIn(): bool
    {
        return session()->get('logged_in') === true;
    }

    /**
     * Redirect theo role sau khi đăng nhập/đăng ký.
     */
    private function redirectByRole()
    {
        $role = session()->get('role');
        if ($role === 'admin') {
            return redirect()->to('/admin');
        }
        return redirect()->to('/');
    }

    private function getCategoriesForLayout(): array
    {
        try {
            return model(CategoryModel::class)->getAllOrdered();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
