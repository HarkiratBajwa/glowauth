<?php

declare(strict_types=1);

namespace GlowAuth\Http\Controllers;

use GlowAuth\Core\Auth;
use GlowAuth\Core\Controller;
use GlowAuth\Core\Request;
use GlowAuth\Core\Response;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (! Auth::check()) {
            // When not logged in, return a redirect Response
            return Response::redirect('/login');
        }

        // When logged in, render the dashboard view
        $this->view('dashboard', [
            'title' => 'Dashboard',
            'user'  => Auth::user(),
        ]);
    }
}
