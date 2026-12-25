@php
    use App\Support\Contact;
    use App\Support\LiveSession;

    $lang = $registration->locale;
    $text = fn (string $key) => config("live_session.{$key}.{$lang}");
    $date = LiveSession::dateLabel();
    $time = LiveSession::timeLabel();
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}">
<head>
    <meta charset="utf-8">
    <title>{{ $text('email.subject') }}</title>
</head>
<body style="font-family: 'Noto Sans Ethiopic', Arial, sans-serif; color: #112222; line-height: 1.7;">
    <p>{{ $text('email.greeting') }} {{ $registration->full_name }},</p>
    <p>{{ $text('success.text') }}</p>
    <p><strong>{{ $text('name') }}</strong></p>
    @if ($date)
        <p>{{ $text('labels.date') }}: {{ $date[$lang] }}<br>{{ $text('labels.time') }}: {{ $time[$lang] }}</p>
        <p><a href="{{ LiveSession::googleCalendarUrl() }}">{{ $text('success.google') }}</a></p>
    @else
        <p>{{ $text('labels.date_soon') }}</p>
    @endif
    @if (LiveSession::joinUrl())
        <p><a href="{{ LiveSession::joinUrl() }}">{{ $text('success.join') }}</a></p>
    @endif
    <p><a href="{{ Contact::telegramUrl() }}">{{ $text('success.telegram') }}</a></p>
    <p>Fortix Tech Solutions</p>
</body>
</html>
