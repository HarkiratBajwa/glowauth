<?php

declare(strict_types=1);

namespace GlowAuth\Http\Controllers;

use GlowAuth\Core\Auth;
use GlowAuth\Core\Controller;
use GlowAuth\Core\Request;
use GlowAuth\Core\Response;
use GlowAuth\Core\Session;

class AuthController extends Controller
{
    public function showLogin(Request $request): void
    {
        $this->view('auth/login', [
            'title'    => 'Login',
            'error'    => Session::getFlash('error'),
            'oldEmail' => Session::getFlash('old_email'),
        ]);
    }

    public function login(Request $request): Response
    {
        $email    = trim((string)$request->input('email', ''));
        $password = (string)$request->input('password', '');

        if ($email === '' || $password === '') {
            Session::flash('error', 'Email and password are required.');
            Session::flash('old_email', $email);
            return Response::redirect('/login');
        }

        if (! Auth::attemptLogin($email, $password)) {
            Session::flash('error', 'Invalid email or password.');
            Session::flash('old_email', $email);
            return Response::redirect('/login');
        }

        return Response::redirect('/dashboard');
    }

    public function showRegister(Request $request): void
    {
        $this->view('auth/register', [
            'title'    => 'Register',
            'error'    => Session::getFlash('error'),
            'success'  => Session::getFlash('success'),
            'oldName'  => Session::getFlash('old_name'),
            'oldEmail' => Session::getFlash('old_email'),
        ]);
    }

    public function register(Request $request): Response
    {
        $name     = trim((string)$request->input('name', ''));
        $email    = trim((string)$request->input('email', ''));
        $password = (string)$request->input('password', '');
        $confirm  = (string)$request->input('password_confirmation', '');

        Session::flash('old_name', $name);
        Session::flash('old_email', $email);

        if ($name === '' || $email === '' || $password === '') {
            Session::flash('error', 'All fields are required.');
            return Response::redirect('/register');
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Invalid email address.');
            return Response::redirect('/register');
        }

        if ($password !== $confirm) {
            Session::flash('error', 'Passwords do not match.');
            return Response::redirect('/register');
        }

        if (! Auth::register($name, $email, $password)) {
            Session::flash('error', 'Email is already taken.');
            return Response::redirect('/register');
        }

        Session::flash('success', 'Registration successful. You can now log in.');
        return Response::redirect('/login');
    }

    public function logout(Request $request): Response
    {
        Auth::logout();
        return Response::redirect('/login');
    }
}
