<?php

namespace App\Http\Controllers;

use App\Mail\TransactionalMail;
use App\Models\Category;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:newsletters,email',
            'categories' => 'array',
            'categories.*' => 'exists:categories,id',
        ]);

        $subscriber = Newsletter::create([
            'email' => $validated['email'],
            'status' => 'active',
            'token' => Str::random(48),
            'subscribed_at' => now(),
        ]);

        // Attach selected categories
        if (!empty($validated['categories'])) {
            $subscriber->categories()->attach($validated['categories']);
        }

        try {
            Mail::to($subscriber->email)->send(new TransactionalMail(
                heading: 'Confirmez votre inscription à la newsletter',
                lines: [
                    'Merci pour votre inscription à la newsletter de '.config('site.name').'.',
                    'Pour recevoir l’essentiel de l’actualité chaque matin, confirmez votre adresse en cliquant sur le bouton ci-dessous.',
                ],
                actionUrl: route('newsletter.confirm', $subscriber->token),
                actionText: 'Confirmer mon inscription',
            ));
        } catch (\Throwable) {
            // L'inscription reste en attente même si l'e-mail ne part pas.
        }

        return redirect()->back()->with('success', 'Merci ! Vérifiez votre boîte mail pour confirmer votre inscription.');
    }

    public function confirm(string $token)
    {
        $subscriber = Newsletter::where('token', $token)->whereNull('confirmed_at')->first();

        if (! $subscriber) {
            return $this->result(false, 'Ce lien de confirmation est invalide ou a déjà été utilisé.');
        }

        $subscriber->update(['confirmed_at' => now()]);

        try {
            Mail::to($subscriber->email)->send(new TransactionalMail(
                heading: 'Bienvenue à la newsletter '.config('site.name'),
                lines: [
                    'Votre inscription est confirmée. Vous recevrez désormais l’essentiel de l’actualité chaque matin.',
                    'Vous pouvez vous désinscrire à tout moment via le lien présent dans chaque newsletter.',
                ],
                actionUrl: route('home'),
                actionText: 'Découvrir le site',
            ));
        } catch (\Throwable) {
            // L'inscription est confirmée même si l'e-mail de bienvenue ne part pas.
        }

        return $this->result(true, 'Votre inscription à la newsletter est confirmée. À très vite !');
    }

    public function unsubscribe(string $token)
    {
        $subscriber = Newsletter::where('token', $token)->where('status', 'active')->first();

        if (! $subscriber) {
            return $this->result(false, 'Ce lien de désinscription est invalide ou a déjà été utilisé.');
        }

        $subscriber->update([
            'status' => 'unsubscribed',
            'unsubscribed_at' => now(),
        ]);

        return $this->result(true, 'Vous avez été désinscrit de la newsletter.');
    }

    private function result(bool $success, string $message)
    {
        return response()->view('public.newsletter-result', [
            'success' => $success,
            'message' => $message,
        ]);
    }
}
