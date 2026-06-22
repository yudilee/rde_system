@props(['field', 'label' => '', 'sort' => null, 'direction' => null])
@php
    $isActive = $sort === $field;
    $newDirection = $isActive && $direction === 'asc' ? 'desc' : 'asc';
    $icon = $isActive ? ($direction === 'asc' ? '&#8593;' : '&#8595;') : '&#8597;';
@endphp
<a href="{{ request()->fullUrlWithQuery(['sort' => $field, 'direction' => $newDirection]) }}" class="text-gray-500 hover:text-gray-700">
    {{ $label }} <span class="text-xs">{!! $icon !!}</span>
</a>
