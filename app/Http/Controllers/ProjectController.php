<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
            [
                'naam' => 'Blog',
                'taal' => 'Python',
                'beschrijving' => 'Een platform waarop gebruikers artikelen kunnen publiceren en lezen',
                'afgerond' => true,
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

    public function create()
    {
        return view('projecten.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'naam' => ['required', 'string', 'min:2', 'max:100'],
            'beschrijving' => ['required', 'string', 'min:10', 'max:500'],
            'taal' => ['required', 'in:PHP,JavaScript,C#'],
            'moeilijkheid' => ['required', 'in:beginner,gevorderd,expert'],
        ],
            [
                'naam.required' => 'Vul een projectnaam in',
                'naam.min' => 'De projectnaam moet minimaal 2 tekens bevatten',
                'naam.max' => 'De projectnaam mag maximaal 100 tekens bevatten',
                'beschrijving.required' => 'Vul een beschrijving in',
                'beschrijving.min' => 'De beschrijving moet minimaal 10 tekens bevatten',
                'beschrijving.max' => 'De beschrijving mag maximaal 500 tekens bevatten',
                'taal.required' => 'Kies een programmeertaal',
                'taal.in' => 'Kies een geldige programmeertaal',
                'moeilijkheid.required' => 'Kies een niveau',
                'moeilijkheid.in' => 'Kies een geldig niveau',
            ]);

        $validated['afgerond'] = $request->boolean('afgerond');

        return view('projecten.bevestiging', [
            'project' => $validated,
        ]);
    }
}
