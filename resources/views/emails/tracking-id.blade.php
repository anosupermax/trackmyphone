<x-mail::message>
# Payment confirmed

Your payment was successful and tracking is now active.

**Tracking ID:** {{ $report->tracking_id }}

**Report reference:** {{ $report->report_code }}

**Device:** {{ $report->device_summary }}

Save this tracking ID and enter it on the Track page to follow the phone's location at any time. Do not share it with anyone you do not trust.

<x-mail::button :url="route('track.show', $report->tracking_id)">
View Tracking
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
