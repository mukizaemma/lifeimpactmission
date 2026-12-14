<?php

namespace App\Livewire\Frontend;

use App\Models\Background;
use App\Models\Message;
use App\Models\Program;
use App\Models\Setting;
use App\Mail\ContactMessageReceived;
use App\Rules\ValidPublicEmail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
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
        $this->names = trim($this->names);
        $this->email = strtolower(trim($this->email));
        $this->message = trim($this->message);

        try {
            // ValidPublicEmail checks the format and that the domain can receive mail.
            $validated = $this->validate([
                'names' => 'required|string|min:2|max:255',
                'email' => ['required', 'max:255', new ValidPublicEmail()],
                'message' => 'required|string|min:10|max:3000',
            ], [
                'names.required' => 'Please tell us your name.',
                'message.min' => 'Please write a little more (at least 10 characters).',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('ilm-alert', type: 'error', title: 'Please check the form', message: e(collect($e->errors())->flatten()->implode(' ')));
            throw $e;
        }

        $record = Message::firstOrCreate([
            'names' => $validated['names'],
            'email' => $validated['email'],
            'message' => $validated['message'],
        ]);

        if ($record->wasRecentlyCreated) {
            $this->emailTeam($validated);
        }

        $this->reset(['names', 'email', 'message']);
        $this->successMessage = '';
        $this->dispatch('ilm-contact-sent',
            whatsapp: $this->whatsappLink($validated),
            name: Str::before($validated['names'], ' '),
        );
    }

    /** Email the organisation after the response is sent, so the visitor never waits on SMTP. */
    private function emailTeam(array $data): void
    {
        $to = optional(Setting::query()->first())->email;
        if (! $to || ! filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        app()->terminating(function () use ($to, $data) {
            try {
                Mail::to($to)->send(new ContactMessageReceived($data['names'], $data['email'], $data['message']));
            } catch (\Throwable $e) {
                Log::warning('Contact message email failed: ' . $e->getMessage());
            }
        });
    }

    /** wa.me link with the message filled in, or null when no valid WhatsApp number is set. */
    private function whatsappLink(array $data): ?string
    {
        $number = Setting::whatsappNumber();
        if (! $number) {
            return null;
        }

        $text = "New message from the website\n\n"
            . "Name: {$data['names']}\n"
            . "Email: {$data['email']}\n\n"
            . Str::limit($data['message'], 1500);

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($text);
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
