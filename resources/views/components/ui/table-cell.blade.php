@props([
    'header' => false,
    'class' => '',
])

@if($header)
    <th {{ $attributes->merge(['class' => 'h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0 ' . $class]) }}>
        {{ $slot }}
    </th>
@else
    <td {{ $attributes->merge(['class' => 'p-4 align-middle [&:has([role=checkbox])]:pr-0 ' . $class]) }}>
        {{ $slot }}
    </td>
@endif