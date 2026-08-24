@component('mail::message')
# Nuevo Mensaje de Contacto

**Perfil:** {{ $contactData['profileType'] ?? 'No especificado' }}

**Nombre:** {{ $contactData['name'] }}

**Institución:** {{ $contactData['institution'] ?? 'No proporcionada' }}

**Ciudad:** {{ $contactData['city'] ?? 'No proporcionada' }}

**Correo:** {{ $contactData['email'] }}

**Teléfono:** {{ $contactData['phone'] ?? 'No proporcionado' }}

Gracias,<br>
{{ config('app.name') }}
@endcomponent
