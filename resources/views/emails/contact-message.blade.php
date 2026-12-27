<x-mail::message>
# New contact message

**Name:** {{ $senderName }}

**Email:** {{ $senderEmail }}

**Subject:** {{ $subjectLine }}

**Message:**

{!! nl2br(e($messageBody)) !!}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
