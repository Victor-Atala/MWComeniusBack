@component('mail::message')
# Nuevo Prospecto Registrado

**Perfil:** {{ $leadData['profileType'] ?? 'No especificado' }}

**Nombre:** {{ $leadData['name'] }}

**Institución:** {{ $leadData['institution'] ?? 'No proporcionada' }}

**Ciudad:** {{ $leadData['city'] ?? 'No proporcionada' }}

**Correo:** {{ $leadData['email'] }}

**Teléfono:** {{ $leadData['phone'] ?? 'No proporcionado' }}

Gracias,<br>
{{ config('app.name') }}
@endcomponent
