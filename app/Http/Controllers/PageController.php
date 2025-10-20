<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Login
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if ($username == 'admin' && $password == 'password') {
        
        session(['username' => $username]);
        return redirect()->route('dashboard', ['username' => $username])
                         ->with('success', 'Login berhasil! Selamat datang, ' . $username);
        } else {
            
            return back()->with('error', 'Username atau Password salah!');
        }
    }

    public function dashboard(Request $request)
    {
        if (!session('username')) {
            return redirect()->route('login');
        }

        $username = session('username');
        return view('dashboard', compact('username'));
    }

    public function pengelolaan(Request $request)
    {
        $books = [
            (object)['id' => 1, 'title' => 'Sad Janet', 'author' => 'Cameron Williamson', 'cover_url' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f', 'rating' => 4],
            (object)['id' => 2, 'title' => 'Braid', 'author' => 'Anne Tyler', 'cover_url' => 'https://images.squarespace-cdn.com/content/v1/52417ba3e4b0992daeb13d8a/70771053-8df9-48ad-9d02-71ee74ace4fe/French+Braid+by+Anne+Tyler.jpg', 'rating' => 3],
            (object)['id' => 3, 'title' => 'Philosophy', 'author' => 'Annette Black', 'cover_url' => 'https://d28hgpri8am2if.cloudfront.net/book_images/onix/cvr9780671201593/story-of-philosophy-9780671201593_hr.jpg', 'rating' => 5],
            (object)['id' => 4, 'title' => 'The Giant in Town', 'author' => 'Robert Fox', 'cover_url' => 'https://static.wixstatic.com/media/fd8ded_72b70ab0211643319356fb00edcaa726~mv2.jpg/v1/fill/w_980,h_980,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/fd8ded_72b70ab0211643319356fb00edcaa726~mv2.jpg', 'rating' => 4],
        ];

        return view('pengelolaan', [
            'books' => $books,
            'username' => $request->query('username')
        ]);
    }

     public function profil(Request $request)
    {
        if (!session('username')) {
            return redirect()->route('login');
        }

        $username = session('username');
        return view('profil', compact('username'));
    }

    public function logout(Request $request)
    {
        $request->session()->flush(); 
        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}
