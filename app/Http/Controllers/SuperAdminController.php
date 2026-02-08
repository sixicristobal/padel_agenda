<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    public function panel()
    {
        return view('superadmin.panel');
    }

    public function suscripciones()
    {
        // Aquí se mostrarán y gestionarán las suscripciones de profesores
        return view('superadmin.suscripciones');
    }
}
