<?php

namespace App\Livewire\Frontend;

use App\Models\Background;
use App\Models\Message;
use App\Models\Program;
use App\Models\Setting;
use App\Rules\ValidPublicEmail;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Contact')]
class Contact extends Component
{
    public string $names = '';
    public string $email = '';
    public string $message = '';
    public string $successMessage = '';

    public function sendMessage(): void
    {
        try {
            $validated = $this->validate([
                'names' => 'required|max:255',
                'email' => ['required', 'max:255', new ValidPublicEmail()],
                'message' => 'required',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('ilm-alert', type: 'error', title: 'Please check the form', message: collect($e->errors())->flatten()->implode(' '));
            throw $e;
        }

        Message::firstOrCreate([
            'names' => $validated['names'],
            'email' => $validated['email'],
            'message' => $validated['message'],
        ]);

        $this->reset(['names', 'email', 'message']);
        $this->successMessage = '';
        $this->dispatch('ilm-alert', type: 'success', title: 'Message sent!', message: 'Thank you for reaching out. We will get back to you soon.');
    }

    public function render()
    {
        return view('frontend.contact', [
            'programs' => Program::latest()->get(),
            'contact' => Setting::query()->first(),
            'about' => Background::first(),
        ]);
    }
}
