<x-mail::message>
{!! $content !!}

@if (filled($actionLabel) && filled($actionUrl))
<x-mail::button :url="$actionUrl">
{{ $actionLabel }}
</x-mail::button>
@endif

@lang('Regards,')<br>
{{ config('app.name') }}

@if ((filled($actionLabel) && filled($actionUrl)) || filled($footerExtra ?? null))
<x-slot:subcopy>
@if (filled($actionLabel) && filled($actionUrl))
@lang(
    "If you're having trouble clicking the \":actionText\" button, copy and paste the URL below\n".
    'into your web browser:',
    ['actionText' => $actionLabel]
) <span class="break-all">[{{ $actionUrl }}]({{ $actionUrl }})</span>

@endif
@if (filled($footerExtra ?? null))
{!! $footerExtra !!}
@endif
</x-slot:subcopy>
@endif
</x-mail::message>
