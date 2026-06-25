<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'first_name.required' => 'O nome é obrigatório.',
            'last_name.required' => 'O sobrenome é obrigatório.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Informe um e-mail válido.',
            'subject.required' => 'O assunto é obrigatório.',
            'message.required' => 'A descrição da solicitação é obrigatória.',
        ]);

        $recipient = Setting::get('email', config('mail.from.address'));

        Mail::to($recipient)->send(new ContactFormMail(
            firstName: $validated['first_name'],
            lastName: $validated['last_name'],
            email: $validated['email'],
            phone: $validated['phone'] ?? null,
            subject: $validated['subject'],
            messageText: $validated['message'],
        ));

        $mailer = config('mail.default');
        $isSimulated = in_array($mailer, ['log', 'array'], true);

        $successMessage = $isSimulated
            ? 'Mensagem registrada com sucesso! Entraremos em contato em breve. (Modo de teste — configure o SMTP para envio real por e-mail.)'
            : 'Mensagem enviada com sucesso! Entraremos em contato em breve.';

        return redirect()
            ->route('contact.index')
            ->with('contact_success', $successMessage);
    }
}
