<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $session['title_en'] }}</title>
</head>
<body style="font-family: sans-serif; color: #122; line-height: 1.6;">
    <p lang="am">ሰላም {{ $registration->name }}፣</p>
    <p>This is a reminder that your Fortix training session starts within 24 hours.</p>
    <p lang="am"><strong>{{ $session['title_am'] }}</strong></p>
    <p><strong>{{ $session['title_en'] }}</strong></p>
    <p>Date: {{ $session['date_label'] }}</p>
    @if ($session['starts_at'])
        <p>Time: {{ $session['starts_at']->timezone('Africa/Addis_Ababa')->format('g:i A') }} EAT</p>
    @endif
    <p>Duration: {{ $session['duration'] }}</p>
    @if ($session['platform_link'] !== '')
        <p>Join: <a href="{{ $session['platform_link'] }}">{{ $session['platform_link'] }}</a></p>
    @else
        <p>Join link: [ADD PLATFORM LINK]</p>
    @endif
    <p>Fortix Tech Solutions</p>
</body>
</html>
