<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Simulando dados que viriam de um Banco de Dados Oracle/SQL
        $nome = "Antônio Costa";
        $vaga = "Estágio em PHP/Laravel";
        
        $habilidades = [
            'PHP & Laravel',
            'Automação com WebDriver',
            'Banco de Dados SQL',
            'Git & GitHub',
            'HTML & CSS'
        ];

        // Manda tudo isso para a view 'welcome'
        return view('welcome', compact('nome', 'vaga', 'habilidades'));
    }
}