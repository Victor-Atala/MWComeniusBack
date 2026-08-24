<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeadRequest;
use App\Models\Lead;
use App\Mail\NewLeadNotificationMail;
use App\Mail\LeadConfirmationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LeadController extends Controller
{
    /**
     * Store a newly created lead in storage and trigger emails.
     *
     * @param  \App\Http\Requests\StoreLeadRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreLeadRequest $request)
    {
        $validated = $request->validated();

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
            unset($validated['recaptchaToken']);
            $lead = Lead::create($validated);

            $destinationEmail = env('MAIL_FROM_ADDRESS', 'tu_correo@gmail.com');
            
            // Notify sales team
            Mail::to($destinationEmail)->send(new NewLeadNotificationMail($lead->toArray()));
            
            // Send confirmation to the lead
            Mail::to($lead->email)->send(new LeadConfirmationMail($lead->toArray()));

        } catch (\Exception $e) {
            Log::error('Error processing lead: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al procesar tu solicitud.',
            ], 500);
        }
        
        return response()->json([
            'success' => true,
            'message' => '¡Gracias por contactarnos! Nos comunicaremos contigo pronto.',
            'data' => $lead
        ], 200);
    }
}
