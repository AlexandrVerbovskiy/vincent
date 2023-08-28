@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) !== 'Laravel')
<img src="{{ asset('images/auswaste_logo_copy.png') }}" class="logo" alt="AusWaste Logo">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
