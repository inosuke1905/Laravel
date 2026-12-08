<?php

namespace App\Http\Controllers;

class ProjectController extends Controller
{
    public function index()
    {
        $projecten = [
            [
                'naam' => 'Webshop',
                'taal' => 'PHP',
                'beschrijving' => 'Een online winkel waar gebruikers producten kunnen bestellen',
                'afgerond' => true,
            ],
            [
                'naam' => 'Portfolio',
                'taal' => 'JavaScript',
                'beschrijving' => 'Een website waarop ik mijn werk laat zien',
                'afgerond' => true,
            ],
            [
                'naam' => 'Reserveringssysteem',
                'taal' => 'PHP',
                'beschrijving' => 'Een applicatie waarmee gebruikers een reservering kunnen maken',
                'afgerond' => false,
            ],
        ];

        return view('projecten.projecten', [
            'projecten' => $projecten,
        ]);
    }

    public function aanbevolen()
    {
        $project = [
            'naam' => 'Reserveringssysteem',
            'taal' => 'PHP',
            'beschrijving' => 'Een applicatie waarmee gebruikers een reservering kunnen maken',
        ];

        return view('projecten.aanbevolen', [
            'project' => $project,
        ]);
    }
}
