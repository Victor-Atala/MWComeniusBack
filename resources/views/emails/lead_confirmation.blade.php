@component('mail::message')
# Hola {{ $leadData['name'] }},

¡Gracias por tu interés en MWComenius! Hemos recibido tu solicitud para una demostración de nuestra plataforma educativa.

Un asesor de nuestro equipo se pondrá en contacto contigo en breve para coordinar la demostración y resolver cualquier duda que tengas sobre cómo podemos ayudar a **{{ $leadData['institution'] ?? 'tu colegio' }}**.

Si tienes alguna pregunta urgente, puedes responder directamente a este correo.

Saludos cordiales,<br>
El equipo de {{ config('app.name') }}
@endcomponent
