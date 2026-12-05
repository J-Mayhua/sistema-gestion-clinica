<?php

if (!function_exists('hd_icon')) {
    function hd_icon(string $name, string $class = ''): string
    {
        static $icons = [
            'tooth' => '<path d="M12 2c-2.5 0-3.5 1.2-5 1.2S4.5 2 3.8 3.2c-.8 1.4-.2 3.6.3 5.2.5 1.5.7 2.8 1.1 5.1.3 1.8.5 3.6 1.5 5 .7 1 1.8 1.5 2.7.8.9-.7 1-2 1.2-3.6.1-1.3.4-2.3.9-2.3s.8 1 .9 2.3c.2 1.6.3 2.9 1.2 3.6.9.7 2 .2 2.7-.8 1-1.4 1.2-3.2 1.5-5 .4-2.3.6-3.6 1.1-5.1.5-1.6 1.1-3.8.3-5.2C20.5 2 19.5 3.2 18 3.2S14.5 2 12 2Z"/>',
            'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
            'calendar' => '<rect x="3" y="4.5" width="18" height="16" rx="2.5"/><path d="M8 2.5v4M16 2.5v4M3 9.5h18"/><path d="M8 13h2M14 13h2M8 17h2M14 17h2"/>',
            'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
            'user' => '<circle cx="12" cy="8" r="3.5"/><path d="M5 20c.7-3.4 3.2-5.5 7-5.5s6.3 2.1 7 5.5"/>',
            'users' => '<path d="M16 20c0-3-1.8-5-4.5-5S7 17 7 20"/><circle cx="11.5" cy="8" r="3.2"/><path d="M17 5.2a3.2 3.2 0 0 1 0 6.2M19 20c0-2.2-.8-3.9-2.2-4.7"/>',
            'log-in' => '<path d="M14 4h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4"/><path d="M10 8l4 4-4 4M14 12H4"/>',
            'log-out' => '<path d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4"/><path d="m15 8 4 4-4 4M19 12H9"/>',
            'stethoscope' => '<path d="M6 3v5a4 4 0 0 0 8 0V3"/><path d="M10 12v2.5a5.5 5.5 0 0 0 11 0V12"/><circle cx="21" cy="9.5" r="2"/><path d="M6 3H4.8M14 3h1.2"/>',
            'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4.5V3h6v1.5M9 9h6M9 13h6M9 17h4"/>',
            'plus' => '<path d="M12 5v14M5 12h14"/>',
            'plus-circle' => '<circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>',
            'trash' => '<path d="M4 7h16M10 3h4l1 4H9l1-4ZM6 7l1 14h10l1-14M10 11v6M14 11v6"/>',
            'refresh' => '<path d="M20 7v5h-5"/><path d="M4 17v-5h5"/><path d="M6.5 8A7 7 0 0 1 19 12M17.5 16A7 7 0 0 1 5 12"/>',
            'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'arrow-left' => '<path d="M19 12H5M11 18l-6-6 6-6"/>',
            'check' => '<path d="m5 12 5 5L20 7"/>',
            'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/>',
            'alert-triangle' => '<path d="M12 3 2.8 19.2A1.2 1.2 0 0 0 3.9 21h16.2a1.2 1.2 0 0 0 1.1-1.8L12 3Z"/><path d="M12 9v5M12 17.5h.01"/>',
            'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
            'x' => '<path d="m7 7 10 10M17 7 7 17"/>',
            'phone' => '<path d="M7 3h3l1.2 4-2 1.5a13 13 0 0 0 6.3 6.3l1.5-2 4 1.2v3a2 2 0 0 1-2.2 2A17.5 17.5 0 0 1 5 5.2 2 2 0 0 1 7 3Z"/>',
            'map-pin' => '<path d="M20 10.5c0 5-8 11-8 11s-8-6-8-11a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10.5" r="2.8"/>',
            'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
            'whatsapp' => '<path d="M20 11.5a8 8 0 0 1-11.8 7L4 20l1.5-4.2A8 8 0 1 1 20 11.5Z"/><path d="M8.5 8.7c.2-.5.4-.5.8-.5h.5c.2 0 .4.1.5.4l.7 1.5c.1.3 0 .5-.2.7l-.6.6c.7 1.3 1.7 2.1 3 2.7l.5-.7c.2-.2.4-.3.7-.2l1.5.7c.3.1.4.3.4.5v.5c0 .5-.3 1-.8 1.2-.8.4-1.8.3-3.2-.4a10 10 0 0 1-4.3-4.3c-.6-1.2-.7-2.2-.3-3Z"/>',
            'facebook' => '<path d="M14 21v-7h2.5l.5-3H14V9c0-.9.3-1.5 1.6-1.5H17V4.9c-.3 0-1.2-.1-2.2-.1-2.2 0-3.8 1.3-3.8 3.9V11H8.5v3H11v7"/>',
            'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
            'chevron-left' => '<path d="m15 6-6 6 6 6"/>',
            'chevron-right' => '<path d="m9 6 6 6-6 6"/>',
            'shield' => '<path d="M12 3 20 6v5.5c0 4.6-3.2 7.8-8 9.5-4.8-1.7-8-4.9-8-9.5V6l8-3Z"/><path d="m8.5 12 2.3 2.3 4.7-4.7"/>',
            'sparkles' => '<path d="M12 3.5 13.4 8l4.5 1.4-4.5 1.4L12 15.5l-1.4-4.7L6.1 9.4 10.6 8 12 3.5Z"/><path d="M19 15.5l.7 2.3 2.3.7-2.3.7L19 21l-.7-1.8-2.3-.7 2.3-.7.7-2.3Z"/>',
            'heart' => '<path d="M20.8 5.8a5.1 5.1 0 0 0-7.2 0L12 7.4l-1.6-1.6a5.1 5.1 0 0 0-7.2 7.2L12 21l8.8-8a5.1 5.1 0 0 0 0-7.2Z"/>',
            'star' => '<path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3Z"/>',
            'search' => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4 4"/>',
            'filter' => '<path d="M3 5h18l-7 8v6l-4 2v-8L3 5Z"/>',
            'eye' => '<path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.6"/>',
            'edit' => '<path d="M4 20h4l11-11a2.8 2.8 0 0 0-4-4L4 16v4Z"/><path d="m13.5 6.5 4 4"/>',
            'home' => '<path d="M3 11 12 3l9 8"/><path d="M5 10v10h14V10M9 20v-6h6v6"/>',
            'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19 12a7 7 0 0 0-.1-1.2l2-1.6-2-3.4-2.4 1a7 7 0 0 0-2-1.2L14.2 3h-4.4l-.3 2.6a7 7 0 0 0-2 1.2l-2.4-1-2 3.4 2 1.6A7 7 0 0 0 5 12c0 .4 0 .8.1 1.2l-2 1.6 2 3.4 2.4-1a7 7 0 0 0 2 1.2l.3 2.6h4.4l.3-2.6a7 7 0 0 0 2-1.2l2.4 1 2-3.4-2-1.6c.1-.4.1-.8.1-1.2Z"/>',
            'message' => '<path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.5L4 20l1.1-4.3A8.5 8.5 0 1 1 21 11.5Z"/>',
            'award' => '<circle cx="12" cy="8" r="5"/><path d="m8.5 12-2 9 5.5-3 5.5 3-2-9"/>',
            'smile' => '<circle cx="12" cy="12" r="9"/><path d="M8.5 14.5a4.5 4.5 0 0 0 7 0M9 9h.01M15 9h.01"/>',
            'target' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
            'activity' => '<path d="M3 12h4l2.5-7 5 14 2.5-7h4"/>',
            'video' => '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="m16 10 5-3v10l-5-3"/>',
            'send' => '<path d="m21 3-7 18-4-7-7-4 18-7Z"/><path d="m10 14 4-4"/>',
            'help' => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 0 1 4.8 1c0 1.8-2.3 2-2.3 3.5M12 17h.01"/>',
            'credit-card' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h3"/>',
            'file' => '<path d="M6 3h8l4 4v14H6V3Z"/><path d="M14 3v5h4M9 13h6M9 17h6"/>',
            'lock' => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        ];

        $body = $icons[$name] ?? $icons['info'];
        $classes = trim('icon ' . $class);

        return '<svg class="' . htmlspecialchars($classes, ENT_QUOTES, 'UTF-8') . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $body . '</svg>';
    }
}
