@php
    $wa = \App\Models\SiteSetting::whatsappConfig();
@endphp

@if($wa['enabled'] && !empty($wa['url']))
    <style>
        /* Lift the template's Back-to-Top button so it never overlaps the WhatsApp button */
        .back-to-top-wrapper {
            bottom: 92px !important;
        }
        .st-wa-float {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 9998;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none !important;
        }
        .st-wa-label {
            background: #ffffff;
            color: #111827;
            font-size: 13.5px;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 999px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.16);
            border: 1px solid rgba(15, 23, 42, 0.08);
            white-space: nowrap;
            opacity: 0;
            transform: translateX(8px);
            pointer-events: none;
            transition: opacity 0.22s ease, transform 0.22s ease;
        }
        .st-wa-float:hover .st-wa-label,
        .st-wa-float:focus-visible .st-wa-label {
            opacity: 1;
            transform: translateX(0);
        }
        .st-wa-btn {
            position: relative;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #25D366;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 26px rgba(37, 211, 102, 0.42);
            transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }
        .st-wa-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: rgba(37, 211, 102, 0.35);
            animation: stWaPulse 2.4s ease-out infinite;
            z-index: -1;
        }
        .st-wa-float:hover .st-wa-btn {
            background: #1ebe5d;
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 14px 30px rgba(37, 211, 102, 0.52);
        }
        .st-wa-btn svg {
            width: 30px;
            height: 30px;
            fill: currentColor;
            display: block;
        }
        @keyframes stWaPulse {
            0% {
                transform: scale(1);
                opacity: 0.7;
            }
            70% {
                transform: scale(1.38);
                opacity: 0;
            }
            100% {
                transform: scale(1.38);
                opacity: 0;
            }
        }
        @media (max-width: 575.98px) {
            .st-wa-float {
                right: 16px;
                bottom: 18px;
            }
            .st-wa-btn {
                width: 54px;
                height: 54px;
            }
            .st-wa-label {
                display: none;
            }
            .back-to-top-wrapper {
                bottom: 84px !important;
            }
        }
    </style>

    <a href="{{ $wa['url'] }}"
       class="st-wa-float"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="{{ $wa['label'] ?: 'Chat with us on WhatsApp' }}"
       title="{{ $wa['label'] ?: 'Chat with us on WhatsApp' }}">
        @if(!empty($wa['label']))
            <span class="st-wa-label">{{ $wa['label'] }}</span>
        @endif
        <span class="st-wa-btn">
            <svg viewBox="0 0 32 32" aria-hidden="true" focusable="false">
                <path d="M16.002 3.2c-7.06 0-12.8 5.74-12.8 12.8 0 2.26.59 4.46 1.71 6.4L3.1 28.8l6.58-1.73a12.74 12.74 0 0 0 6.32 1.67h.01c7.06 0 12.8-5.74 12.8-12.8 0-3.42-1.33-6.64-3.75-9.05A12.72 12.72 0 0 0 16.002 3.2zm0 23.38h-.01a10.6 10.6 0 0 1-5.4-1.48l-.39-.23-3.9 1.02 1.04-3.8-.25-.4a10.58 10.58 0 0 1-1.62-5.64c0-5.85 4.76-10.61 10.62-10.61 2.83 0 5.5 1.1 7.5 3.11a10.54 10.54 0 0 1 3.1 7.51c0 5.85-4.76 10.61-10.61 10.61zm5.82-7.95c-.32-.16-1.88-.93-2.18-1.03-.29-.11-.5-.16-.72.16-.21.32-.82 1.03-1.01 1.24-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.9-1.78-2.22-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66s1.15 3.09 1.31 3.3c.16.21 2.26 3.45 5.47 4.84.76.33 1.36.53 1.82.67.77.24 1.46.21 2.01.13.61-.09 1.88-.77 2.15-1.51.27-.74.27-1.38.19-1.51-.08-.13-.29-.21-.61-.37z"/>
            </svg>
        </span>
    </a>
@endif
