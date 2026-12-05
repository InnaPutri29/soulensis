@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
<img src="{{ rtrim(config('app.url'), '/') }}/images/logo-wordmark.png" alt="{{ trim(strip_tags($slot)) }}" height="30" style="height: 30px; width: auto; max-width: 180px; border: 0;">
</a>
</td>
</tr>
