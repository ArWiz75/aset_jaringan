@props([
    'size'     => 'md',    // 'sm', 'md', 'lg'
    'showText' => true,
    'subText'  => 'DISKOMINFO',
])

@php
    $configs = [
        'sm' => [
            'boxSize'    => '32px',
            'radius'     => '9px',
            'iconSize'   => 18,
            'titleSize'  => '0.85rem',
            'subSize'    => '0.58rem',
            'dotSize'    => '5px',
            'gap'        => '0.55rem',
        ],
        'md' => [
            'boxSize'    => '38px',
            'radius'     => '11px',
            'iconSize'   => 21,
            'titleSize'  => '0.95rem',
            'subSize'    => '0.62rem',
            'dotSize'    => '6px',
            'gap'        => '0.75rem',
        ],
        'lg' => [
            'boxSize'    => '52px',
            'radius'     => '15px',
            'iconSize'   => 28,
            'titleSize'  => '1.35rem',
            'subSize'    => '0.72rem',
            'dotSize'    => '7px',
            'gap'        => '0.85rem',
        ],
    ];

    $cfg = $configs[$size] ?? $configs['md'];
@endphp

<div style="display:inline-flex; align-items:center; gap:{{ $cfg['gap'] }}; text-decoration:none; vertical-align:middle;">
    {{-- Modern Glowing Icon Mark (Self-contained Pure CSS) --}}
    <div style="
        width: {{ $cfg['boxSize'] }};
        height: {{ $cfg['boxSize'] }};
        min-width: {{ $cfg['boxSize'] }};
        min-height: {{ $cfg['boxSize'] }};
        border-radius: {{ $cfg['radius'] }};
        background: linear-gradient(135deg, #4f46e5 0%, #0284c7 50%, #06b6d4 100%);
        border: 1px solid rgba(255, 255, 255, 0.22);
        box-shadow: 0 4px 14px rgba(6, 182, 212, 0.35), 0 0 20px rgba(79, 70, 229, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        flex-shrink: 0;
        box-sizing: border-box;
    ">
        {{-- High-tech Network Topology Vector --}}
        <svg width="{{ $cfg['iconSize'] }}" height="{{ $cfg['iconSize'] }}" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:block;">
            <!-- Outer cyber contour -->
            <path d="M12 2.5L20 7V17L12 21.5L4 17V7L12 2.5Z" stroke="rgba(255,255,255,0.35)" stroke-width="1.2" stroke-linejoin="round"/>
            <!-- Data highway connections -->
            <path d="M12 6.5V11M12 13V17.5M6 8.5L10.5 11M13.5 13L18 15.5M18 8.5L13.5 11M10.5 13L6 15.5M6 8.5H18M6 15.5H18" stroke="#ffffff" stroke-width="1.4" stroke-linecap="round"/>
            <!-- Glowing central core hub -->
            <circle cx="12" cy="12" r="2.5" fill="#38bdf8" stroke="#ffffff" stroke-width="1.6"/>
            <!-- Peripheral regional nodes -->
            <circle cx="6" cy="8.5" r="1.5" fill="#ffffff"/>
            <circle cx="18" cy="8.5" r="1.5" fill="#ffffff"/>
            <circle cx="6" cy="15.5" r="1.5" fill="#ffffff"/>
            <circle cx="18" cy="15.5" r="1.5" fill="#ffffff"/>
        </svg>
    </div>

    {{-- Brand Typography --}}
    @if($showText)
        <div style="display:flex; flex-direction:column; line-height:1.15; text-align:left;">
            <div style="
                font-size: {{ $cfg['titleSize'] }};
                font-weight: 800;
                color: #ffffff;
                letter-spacing: -0.01em;
                display: flex;
                align-items: center;
                gap: 4px;
            ">
                <span>Aset</span>
                <span style="
                    background: linear-gradient(90deg, #38bdf8, #818cf8);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                ">Jaringan</span>
            </div>
            @if($subText)
                <div style="
                    font-size: {{ $cfg['subSize'] }};
                    color: #94a3b8;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.12em;
                    margin-top: 3px;
                    display: flex;
                    align-items: center;
                    gap: 5px;
                ">
                    <span style="
                        display: inline-block;
                        width: {{ $cfg['dotSize'] }};
                        height: {{ $cfg['dotSize'] }};
                        border-radius: 50%;
                        background: #10b981;
                        box-shadow: 0 0 6px #10b981;
                        flex-shrink: 0;
                    "></span>
                    <span style="color:#a5b4fc;">{{ $subText }}</span>
                </div>
            @endif
        </div>
    @endif
</div>
