@component('mail::message')
# Vaša rezervacija je potrjena

Spoštovani {{ $reservation->fullname }},

veseli nas, da vam lahko sporočimo, da je vaša rezervacija avtodoma potrjena.

@component('mail::table')
| Termin najema | |
| :------------ | --: |
| Od | **{{ date('d.m.Y', strtotime($reservation->date_from)) }}** |
| Do | **{{ date('d.m.Y', strtotime($reservation->date_to)) }}** |
| Število dni | **{{ $reservation->days }}** |
| Skupna cena | **{{ number_format($reservation->price, 2, ',', '.') }} €** |
@endcomponent

**Dodatna oprema**

@forelse(array_filter(array_map('trim', explode(',', (string) $reservation->extras))) as $extra)
- {{ $extra }}
@empty
/
@endforelse

Za vprašanja nam lahko odgovorite kar na to sporočilo.

Lep pozdrav,<br>
Avto Welt
@endcomponent
