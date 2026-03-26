<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class MainController extends Controller
{
    public function nova_pagina()
    {
        return view('nova_pagina');
    }
    public function testes(Request $request){
        //dados do usuario autenticado
        $username = Auth::user()->email;
        echo $username;
    }

    public function nova_pagina_publica()
    {
        return view('nova_pagina_publica');
    }

    public function main_logout(){

        Auth::logout();

        session()->invalidate();
        session()->regenerateToken();

        return redirect('/');
    }
}
