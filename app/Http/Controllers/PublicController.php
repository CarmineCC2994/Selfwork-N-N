<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller
{
    public array $users = [
        [
            'name' => 'Elena',
            'surname' => 'Verdi',
            'role' => 'Botanica e Responsabile Serra',
        ],
        [
            'name' => 'Marco',
            'surname' => 'Boschi',
            'role' => 'Esperto di Piante da Interno e Tropicali',
        ],
        [
            'name' => 'Chiara',
            'surname' => 'Foglia',
            'role' => 'Vivaista e Consulente di Giardinaggio',
        ],
    ];

    public function homepage()
    {
        return view('homepage');
    }

    public function aboutUs()
    {
        return view('about-us', ['users' => $this->users]);
    }

    public function aboutUsDetail(string $name)
    {
        foreach ($this->users as $user) {
            if (strtolower($user['name']) === strtolower($name)) {
                return view('about-us-detail', compact('user'));
            }
        }

        abort(404);
    }

    public function contacts()
    {
        return view('contacts');
    }

    public function contactsSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'message' => 'required|string|min:5',
        ]);

        Mail::to('info@botanicashop.it')->send(
            new ContactMail(
                $validated['name'],
                $validated['email'],
                $validated['message']
            )
        );

        return redirect()
            ->route('contacts')
            ->with('success', 'Messaggio inviato con successo! Ti risponderemo al più presto.');
    }
}