<x-mail::message>
# Payment confirmed

Your payment was successful and your tracking ID is ready.

**Tracking ID:** {{ $purchase->tracking_id }}

Enter this tracking ID on the Start Tracking page and fill in the phone details to begin. After that, enter it on the Track page at any time to follow the phone's location. Do not share it with anyone you do not trust.

<x-mail::button :url="route('reports.create')">
Complete the form
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
