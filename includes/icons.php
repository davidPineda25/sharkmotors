<?php

if (!function_exists('icon')) {
    function icon(string $name, string $class = 'icon'): string
    {
        $paths = [
            'dashboard'   => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
            'clipboard'   => '<path d="M9 4h6a1 1 0 0 1 1 1v1H8V5a1 1 0 0 1 1-1z"/><rect x="5" y="6" width="14" height="15" rx="2"/><path d="M9 12h6M9 16h6"/>',
            'box'         => '<path d="M21 8 12 3 3 8v8l9 5 9-5V8z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
            'truck'       => '<rect x="1" y="6" width="13" height="10" rx="1"/><path d="M14 9h4l3 3v4h-7z"/><circle cx="5" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
            'users'       => '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.5"/><path d="M21 20c0-2.5-1.8-4.6-4.2-5.4"/>',
            'shield'      => '<path d="M12 3l7 3v6c0 5-3.5 7.5-7 9-3.5-1.5-7-4-7-9V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
            'bell'        => '<path d="M6 9a6 6 0 1 1 12 0c0 3 1 4.5 2 6H4c1-1.5 2-3 2-6z"/><path d="M10 19a2 2 0 0 0 4 0"/>',
            'settings'    => '<circle cx="12" cy="12" r="3"/><path d="M19.4 13a1.7 1.7 0 0 0 0-2l1.4-1.6-1.5-2.6-2 .6a1.7 1.7 0 0 0-1.7-1l-.4-2.1h-3l-.4 2.1a1.7 1.7 0 0 0-1.7 1l-2-.6-1.5 2.6L6 11a1.7 1.7 0 0 0 0 2l-1.4 1.6 1.5 2.6 2-.6a1.7 1.7 0 0 0 1.7 1l.4 2.1h3l.4-2.1a1.7 1.7 0 0 0 1.7-1l2 .6 1.5-2.6L19.4 13z"/>',
            'logout'      => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>',
            'plus'        => '<path d="M12 5v14M5 12h14"/>',
            'pencil'      => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>',
            'trash'       => '<path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/>',
            'alert'       => '<path d="M12 9v4"/><path d="M12 17h.01"/><path d="M10.3 3.9 1.8 18a1.7 1.7 0 0 0 1.5 2.6h17.4a1.7 1.7 0 0 0 1.5-2.6L13.7 3.9a1.7 1.7 0 0 0-3 0z"/>',
            'chevron-right' => '<path d="M9 18l6-6-6-6"/>',
            'arrow-up'    => '<path d="M12 19V5M5 12l7-7 7 7"/>',
            'arrow-down'  => '<path d="M12 5v14M19 12l-7 7-7-7"/>',
            'minus'       => '<path d="M5 12h14"/>',
            'check-circle'=> '<circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.5 2.5 5-5"/>',
            'x-circle'    => '<circle cx="12" cy="12" r="9"/><path d="M9 9l6 6M15 9l-6 6"/>',
            'close'       => '<path d="M6 6l12 12M18 6L6 18"/>',
            'search'      => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>',
        ];

        $body = $paths[$name] ?? $paths['alert'];

        return '<svg class="' . htmlspecialchars($class, ENT_QUOTES) . '" viewBox="0 0 24 24" fill="none" '
            . 'stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" '
            . 'aria-hidden="true">' . $body . '</svg>';
    }
}