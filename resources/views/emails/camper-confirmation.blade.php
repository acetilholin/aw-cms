@component('mail::message')
# Hvala za vaše povpraševanje

Spoštovani {{ $data['fullname'] }},

prejeli smo vaše povpraševanje za najem kamperja. Podatke o rezervaciji vam bomo v kratkem potrdili.

@component('mail::table')
| Termin najema | |
| :------------ | --: |
| Od | **{{ date('d.m.Y', strtotime($data['dateFrom'])) }}** |
| Do | **{{ date('d.m.Y', strtotime($data['dateTo'])) }}** |
| Število dni | **{{ $data['days'] }}** |
| Skupna cena | **{{ number_format($data['price'], 2, ',', '.') }} €** |
@endcomponent

**Dodatna oprema**

@forelse(array_filter(array_map('trim', explode(',', (string) ($data['extras'] ?? '')))) as $extra)
- {{ $extra }}
@empty
/
@endforelse

@if(!empty($data['message']))
**Vaše sporočilo**

{!! nl2br(e($data['message'])) !!}
@endif

Za vprašanja nam lahko odgovorite kar na to sporočilo.

Lep pozdrav,<br>
Avto Welt
@endcomponent
