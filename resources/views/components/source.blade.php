@props(['resource', 'prefix' => null])

@php($title = $prefix ? $prefix.': '.$resource->title : $resource->title)

{{-- A source of a lesson: its name, a link if it has an address, and what it costs to open. --}}
@if ($resource->url)
    <a href="{{ $resource->url }}" target="_blank" rel="noopener noreferrer" class="inline-block py-2.5 font-bold text-brand underline [overflow-wrap:anywhere]">{{ $title }}<x-icon name="external" size="16" class="ml-1 inline align-[-2px]" /><span class="sr-only"> (opens in a new tab)</span></a>
@else
    <span>{{ $title }}</span>
@endif
<span class="ml-1 inline-block rounded-full bg-green-100 px-2.5 text-sm font-bold text-green-800">{{ $resource->access_label }}</span>
