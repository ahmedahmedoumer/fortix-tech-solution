{{-- The server and the browser both write here. The value is a key of config('live_session.errors'). --}}
@php $message = config('live_session.errors.'.$errors->first($field)); @endphp
<p id="error-{{ $field }}" class="field-error" role="alert" @unless (isset($message['en'])) hidden @endunless>
    @if (isset($message['en']))<x-t :text="$message" />@endif
</p>
