<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected $service;

    public function __construct(SettingService $service)
    {
        $this->service = $service;
    }

    /**
     * Show the form for editing settings.
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        $settings = $this->service->all();
        return view('admin.settings.edit', compact('settings'));
    }

    /**
     * Update settings.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'library_name' => 'required|string|max:100',
            'contact_email' => 'required|email|max:255',
            'max_borrow_days' => 'required|integer|min:1|max:365',
            'max_borrow_books' => 'required|integer|min:1|max:50',
        ], [
            'library_name.required' => 'Le nom de la bibliothèque est requis.',
            'contact_email.required' => "L'adresse e-mail de contact est requise.",
            'contact_email.email' => "L'adresse e-mail de contact doit être une adresse e-mail valide.",
            'max_borrow_days.required' => "La durée maximale d'emprunt est requise.",
            'max_borrow_days.integer' => "La durée maximale d'emprunt doit être un nombre entier.",
            'max_borrow_days.min' => "La durée maximale d'emprunt doit être d'au moins 1 jour.",
            'max_borrow_books.required' => 'Le nombre maximum de livres empruntables est requis.',
            'max_borrow_books.integer' => 'Le nombre maximum de livres doit être un nombre entier.',
            'max_borrow_books.min' => 'Le nombre maximum de livres doit être d\'au moins 1.',
        ]);

        $this->service->update($validated);

        return redirect()->route('admin.settings.edit')->with('success', 'Les paramètres de la bibliothèque ont été mis à jour avec succès.');
    }
}
