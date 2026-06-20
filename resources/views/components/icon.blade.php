@props(['name' => 'dot', 'class' => 'h-5 w-5'])
@php
    $paths = [
        'home' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 9.5 12 3l9 6.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 10v10h14V10"/>',
        'grid' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/>',
        'bag' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12l-1 13H7L6 7z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 7a3 3 0 0 1 6 0"/>',
        'plus' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>',
        'dashboard' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 13h6V4H4zM14 20h6V4h-6zM4 20h6v-4H4z"/>',
        'calendar' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v15H4zM4 10h16M8 3v4M16 3v4"/>',
        'users' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1"/><circle cx="9.5" cy="8" r="3"/><path stroke-linecap="round" stroke-linejoin="round" d="M17 11a3 3 0 1 0-2-5.2M21 19v-1a4 4 0 0 0-3-3.8"/>',
        'truck' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 6h11v9H3zM14 9h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.6"/><circle cx="17" cy="18" r="1.6"/>',
        'card' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18v10H3zM3 11h18"/>',
        'phone' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 3h10v18H7zM10 18h4"/>',
        'list' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
        'chef' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10M7 17h10M8 17V9a4 4 0 1 1 8 0v8"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 9a3 3 0 0 1-1-5.8A3 3 0 0 1 12 3a3 3 0 0 1 5-.2A3 3 0 0 1 16 9"/>',
        'bell' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"/>',
        'logout' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3m0 0 4-4m-4 4 4 4M11 4h6a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6"/>',
        'book' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.5C10.5 5 8 4.5 4 5v13c4-.5 6.5 0 8 1.5 1.5-1.5 4-2 8-1.5V5c-4-.5-6.5 0-8 1.5zM12 6.5V20"/>',
        'doc' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l4 4v14H7zM14 3v4h4M9 12h6M9 16h6"/>',
        'chevron-right' => '<path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6"/>',
        'dot' => '<circle cx="12" cy="12" r="3"/>',
    ];
    $d = $paths[$name] ?? $paths['dot'];
@endphp
<svg xmlns="http://www.w3.org/2000/svg" class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
    {!! $d !!}
</svg>
