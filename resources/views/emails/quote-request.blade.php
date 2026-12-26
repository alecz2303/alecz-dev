<div style="font-family:system-ui,sans-serif;color:#1a1815;line-height:1.6">
    <h1 style="font-size:20px">{{ __('ui.quote.mail_subject') }}</h1>
    <p><strong>{{ $labels['type'] }}:</strong> {{ $typeLabel }}</p>
    <p><strong>{{ $labels['goal'] }}:</strong> {{ $goalLabel }}</p>
    <p><strong>{{ $labels['project'] }}:</strong><br>{{ $data['description'] ?: $labels['empty'] }}</p>
    <hr style="border:0;border-top:1px solid #e7e1d6">
    <p><strong>{{ $labels['name'] }}:</strong> {{ $data['name'] }}</p>
    <p><strong>{{ $labels['email'] }}:</strong> {{ $data['email'] }}</p>
    @if (!empty($data['whatsapp']))
        <p><strong>{{ $labels['whatsapp'] }}:</strong> {{ $data['whatsapp'] }}</p>
    @endif
</div>
