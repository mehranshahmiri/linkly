<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function signup()
    {
        $invite = (string) env('linkly.invite', '');
        $errors = [];

        if ($this->request->is('post')) {
            if ($this->tooMany('signup', 10)) {
                $errors[] = 'Too many tries. Please wait a few minutes.';
            } else {
                $handle = strtolower(trim((string) $this->request->getPost('handle')));
                $email  = strtolower(trim((string) $this->request->getPost('email')));
                $pass   = (string) $this->request->getPost('password');
                $users  = model(UserModel::class);

                if ($invite !== '' && ! hash_equals($invite, trim((string) $this->request->getPost('invite')))) {
                    $errors[] = 'That invite code is not right.';
                }
                if (! preg_match('/^[a-z0-9_]{3,30}$/', $handle) || in_array($handle, UserModel::RESERVED, true)) {
                    $errors[] = 'Pick a name of 3 to 30 letters, numbers or underscores.';
                } elseif ($users->where('handle', $handle)->first()) {
                    $errors[] = 'That name is taken.';
                }
                if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
                    $errors[] = 'Enter a valid email address.';
                } elseif (! $errors && $users->where('email', $email)->first()) {
                    $errors[] = 'That email already has a page. Log in instead.';
                }
                if (strlen($pass) < 8 || strlen($pass) > 72) {
                    $errors[] = 'Use a password of 8 to 72 characters.';
                }

                if (! $errors) {
                    $id = $users->insert(['handle' => $handle, 'email' => $email, 'name' => $handle, 'bio' => '', 'theme' => 'light',
                        'password' => password_hash($pass, PASSWORD_DEFAULT)]);

                    return $this->start((int) $id);
                }
            }
        }

        return view('signup', ['title' => 'Create your page', 'errors' => $errors, 'needsInvite' => $invite !== '']);
    }

    public function login()
    {
        $errors = [];

        if ($this->request->is('post')) {
            if ($this->tooMany('login', 8)) {
                $errors[] = 'Too many tries. Please wait a few minutes.';
            } else {
                $user = model(UserModel::class)->where('email', strtolower(trim((string) $this->request->getPost('email'))))->first();
                if ($user && password_verify((string) $this->request->getPost('password'), $user['password'])) {
                    return $this->start((int) $user['id']);
                }
                $errors[] = 'Wrong email or password.';
            }
        }

        return view('login', ['title' => 'Log in', 'errors' => $errors]);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/');
    }

    private function start(int $id)
    {
        session()->regenerate(true);
        session()->set('uid', $id);

        return redirect()->to('/dashboard');
    }

    /** At most $max attempts per visitor in ten minutes. */
    private function tooMany(string $what, int $max): bool
    {
        return ! service('throttler')->check($what . '-' . md5($this->request->getIPAddress()), $max, 600);
    }
}
