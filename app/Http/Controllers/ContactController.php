<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Lead;
use App\Mail\ContactFormSubmitted;

use Illuminate\Support\Facades\Http;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'profileType' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'institution' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'recaptchaToken' => 'required|string',
        ]);

        // Validar token con Google
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET_KEY'),
            'response' => $validated['recaptchaToken'],
        ]);

        if (!$response->json('success')) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación anti-spam (ReCAPTCHA).'
            ], 422);
        }

        try {
            // Guardar respaldo en SQLite
            unset($validated['recaptchaToken']);
            Lead::create($validated);

            // Obtener el correo destino desde env()
            $destinationEmail = env('MAIL_FROM_ADDRESS', 'tu_correo@gmail.com');
            Mail::to($destinationEmail)->send(new ContactFormSubmitted($validated));
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al enviar el correo.',
                'error' => $e->getMessage()
            ], 500);
        }
        
        return response()->json([
            'success' => true,
            'message' => '¡Gracias por contactarnos! Nos comunicaremos contigo pronto.',
            'data' => $validated
        ], 200);
    }
}
