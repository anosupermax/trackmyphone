<x-mail::message>
# {{ $heading }}

{{ $intro }}

@foreach ($details as $detail)
**{{ $detail['label'] }}:** {{ $detail['value'] }}

@endforeach

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
