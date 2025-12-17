<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function dashboard()
    {
        return view('sections.dashboard');
    }
    public function encuestas()
    {
        return view('sections.encuestas');
    }
    public function examenes()
    {
        return view('sections.examenes');
    }
    public function usuarios()
    {
        return view('sections.usuarios');
    }
    public function reportes()
    {
        return view('sections.reportes');
    }
    public function ajustes()
    {
        return view('sections.configuracion');
    }
    public function permisos()
    {
        return view('sections.permisos');
    }
}
