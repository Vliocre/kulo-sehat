@props(['pane' => false])

@php
    $idPrefix = $pane ? 'hbg-pane' : 'hbg-site';
@endphp

<div class="helavio-bg {{ $pane ? 'helavio-bg--pane' : '' }}" aria-hidden="true">
    {{-- Layer 1: Living pastel mint-teal-aqua aurora glows --}}
    <div class="helavio-bg__glows">
        <span class="helavio-bg__glow helavio-bg__glow--a"></span>
        <span class="helavio-bg__glow helavio-bg__glow--b"></span>
        <span class="helavio-bg__glow helavio-bg__glow--c"></span>
    </div>

    {{-- Layer 2: Animated geometric bokeh, thin rings, 45° dot-streaks, and hollow × clusters --}}
    <svg class="helavio-bg__svg" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="{{ $idPrefix }}-orb-light" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.56" />
                <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.16" />
            </linearGradient>
            <linearGradient id="{{ $idPrefix }}-orb-mint" x1="15%" y1="10%" x2="85%" y2="90%">
                <stop offset="0%" stop-color="#6EE7C8" stop-opacity="0.34" />
                <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.18" />
            </linearGradient>
            <linearGradient id="{{ $idPrefix }}-orb-teal" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#14B89A" stop-opacity="0.22" />
                <stop offset="100%" stop-color="#A7F3D0" stop-opacity="0.26" />
            </linearGradient>
            <linearGradient id="{{ $idPrefix }}-line-se" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.12" />
                <stop offset="60%" stop-color="#FFFFFF" stop-opacity="0.82" />
                <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.98" />
            </linearGradient>
            <linearGradient id="{{ $idPrefix }}-line-ne" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.12" />
                <stop offset="60%" stop-color="#FFFFFF" stop-opacity="0.82" />
                <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.98" />
            </linearGradient>
            <linearGradient id="{{ $idPrefix }}-line-nw" x1="100%" y1="100%" x2="0%" y2="0%">
                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.12" />
                <stop offset="60%" stop-color="#FFFFFF" stop-opacity="0.82" />
                <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.98" />
            </linearGradient>
            <path id="{{ $idPrefix }}-cross"
                  d="M -2.7 -8.5 A 2.7 2.7 0 0 1 2.7 -8.5 L 2.7 -2.7 L 8.5 -2.7 A 2.7 2.7 0 0 1 8.5 2.7 L 2.7 2.7 L 2.7 8.5 A 2.7 2.7 0 0 1 -2.7 8.5 L -2.7 2.7 L -8.5 2.7 A 2.7 2.7 0 0 1 -8.5 -2.7 L -2.7 -2.7 Z"
                  transform="rotate(45)" />
        </defs>

        {{-- Soft translucent bokeh orbs --}}
        <g class="hbg-float-a">
            <circle cx="14" cy="208" r="126" fill="url(#{{ $idPrefix }}-orb-light)" />
        </g>
        <g class="hbg-float-b">
            <circle cx="206" cy="496" r="98" fill="url(#{{ $idPrefix }}-orb-light)" />
        </g>
        <g class="hbg-float-c">
            <circle cx="282" cy="816" r="84" fill="url(#{{ $idPrefix }}-orb-mint)" />
        </g>
        <g class="hbg-float-slow">
            <circle cx="482" cy="935" r="196" fill="url(#{{ $idPrefix }}-orb-light)" />
        </g>
        <g class="hbg-float-b">
            <circle cx="710" cy="84" r="64" fill="url(#{{ $idPrefix }}-orb-light)" />
        </g>
        <g class="hbg-float-slow">
            <circle cx="922" cy="-16" r="174" fill="url(#{{ $idPrefix }}-orb-mint)" />
        </g>
        <g class="hbg-float-a">
            <circle cx="1044" cy="596" r="144" fill="url(#{{ $idPrefix }}-orb-light)" />
        </g>
        <g class="hbg-float-c">
            <circle cx="842" cy="646" r="56" fill="url(#{{ $idPrefix }}-orb-teal)" />
        </g>
        <g class="hbg-float-b">
            <circle cx="1428" cy="212" r="108" fill="url(#{{ $idPrefix }}-orb-mint)" />
            <circle cx="1434" cy="610" r="86" fill="url(#{{ $idPrefix }}-orb-light)" />
        </g>
        <g class="hbg-float-slow">
            <circle cx="1194" cy="912" r="146" fill="url(#{{ $idPrefix }}-orb-teal)" />
        </g>

        {{-- Crisp thin large & small circle rings --}}
        <g class="hbg-ring-a" fill="none" stroke="#FFFFFF" stroke-opacity="0.82" stroke-width="1.5">
            <circle cx="-18" cy="382" r="176" />
        </g>
        <g class="hbg-ring-b" fill="none" stroke="#FFFFFF" stroke-opacity="0.78" stroke-width="1.5">
            <circle cx="1136" cy="-24" r="126" />
        </g>
        <g class="hbg-ring-a" fill="none" stroke="#FFFFFF" stroke-opacity="0.80" stroke-width="1.5">
            <circle cx="1448" cy="738" r="146" />
        </g>

        {{-- Scattered mid & tiny floating rings + soft dots --}}
        <g class="hbg-bob-1">
            <circle cx="212" cy="40" r="22" fill="#FFFFFF" fill-opacity="0.34" />
            <circle cx="238" cy="24" r="6" fill="none" stroke="#FFFFFF" stroke-opacity="0.85" stroke-width="1.35" />
            <circle cx="748" cy="26" r="15" fill="none" stroke="#FFFFFF" stroke-opacity="0.86" stroke-width="1.5" />
            <circle cx="776" cy="144" r="5" fill="none" stroke="#FFFFFF" stroke-opacity="0.80" stroke-width="1.3" />
        </g>
        <g class="hbg-bob-2">
            <circle cx="328" cy="378" r="16" fill="url(#{{ $idPrefix }}-orb-teal)" />
            <circle cx="352" cy="396" r="6.5" fill="none" stroke="#FFFFFF" stroke-opacity="0.88" stroke-width="1.35" />
            <circle cx="1092" cy="64" r="12" fill="none" stroke="#FFFFFF" stroke-opacity="0.90" stroke-width="1.5" />
            <circle cx="1226" cy="346" r="26" fill="url(#{{ $idPrefix }}-orb-teal)" />
            <circle cx="1254" cy="336" r="17" fill="none" stroke="#FFFFFF" stroke-opacity="0.88" stroke-width="1.5" />
        </g>
        <g class="hbg-bob-3">
            <circle cx="430" cy="744" r="13" fill="none" stroke="#FFFFFF" stroke-opacity="0.90" stroke-width="1.5" />
            <circle cx="394" cy="762" r="20" fill="#FFFFFF" fill-opacity="0.28" />
            <circle cx="856" cy="576" r="9.5" fill="none" stroke="#FFFFFF" stroke-opacity="0.88" stroke-width="1.4" />
            <circle cx="1378" cy="614" r="12" fill="none" stroke="#FFFFFF" stroke-opacity="0.90" stroke-width="1.5" />
        </g>

        {{-- 45° Diagonal comet/dot-lines (4 corner pairs gliding smoothly along exact 45° vectors) --}}
        {{-- Top-left pair (↘) --}}
        <g class="hbg-streak-se-1">
            <line x1="28" y1="-42" x2="310" y2="240" stroke="url(#{{ $idPrefix }}-line-se)" stroke-width="2" stroke-linecap="round" />
            <circle cx="310" cy="240" r="4.5" fill="#FFFFFF" />
        </g>
        <g class="hbg-streak-se-2">
            <line x1="-18" y1="-16" x2="202" y2="204" stroke="url(#{{ $idPrefix }}-line-se)" stroke-width="1.8" stroke-linecap="round" />
            <circle cx="202" cy="204" r="3.8" fill="#FFFFFF" />
        </g>

        {{-- Top-right pair (↘) --}}
        <g class="hbg-streak-se-3">
            <line x1="1218" y1="-34" x2="1396" y2="144" stroke="url(#{{ $idPrefix }}-line-se)" stroke-width="2" stroke-linecap="round" />
            <circle cx="1396" cy="144" r="4.2" fill="#FFFFFF" />
        </g>
        <g class="hbg-streak-se-4">
            <line x1="1158" y1="-38" x2="1316" y2="120" stroke="url(#{{ $idPrefix }}-line-se)" stroke-width="1.8" stroke-linecap="round" />
            <circle cx="1316" cy="120" r="3.6" fill="#FFFFFF" />
        </g>

        {{-- Bottom-left pair (↗) --}}
        <g class="hbg-streak-ne-1">
            <line x1="-24" y1="862" x2="164" y2="674" stroke="url(#{{ $idPrefix }}-line-ne)" stroke-width="2" stroke-linecap="round" />
            <circle cx="164" cy="674" r="4.2" fill="#FFFFFF" />
        </g>
        <g class="hbg-streak-ne-2">
            <line x1="-18" y1="922" x2="96" y2="808" stroke="url(#{{ $idPrefix }}-line-ne)" stroke-width="1.8" stroke-linecap="round" />
            <circle cx="96" cy="808" r="3.6" fill="#FFFFFF" />
        </g>

        {{-- Bottom-right pair (↖) --}}
        <g class="hbg-streak-nw-1">
            <line x1="1044" y1="942" x2="836" y2="734" stroke="url(#{{ $idPrefix }}-line-nw)" stroke-width="2" stroke-linecap="round" />
            <circle cx="836" cy="734" r="4.2" fill="#FFFFFF" />
        </g>
        <g class="hbg-streak-nw-2">
            <line x1="1112" y1="958" x2="946" y2="792" stroke="url(#{{ $idPrefix }}-line-nw)" stroke-width="1.8" stroke-linecap="round" />
            <circle cx="946" cy="792" r="3.6" fill="#FFFFFF" />
        </g>

        {{-- Hollow rounded × × × × × strips (top horizontal, left vertical, bottom-right horizontal) --}}
        <g class="hbg-strip-h1" fill="none" stroke="#FFFFFF" stroke-opacity="0.82" stroke-width="1.35">
            <use href="#{{ $idPrefix }}-cross" x="358" y="34" class="hbg-x-pulse" style="animation-delay: 0s;" />
            <use href="#{{ $idPrefix }}-cross" x="400" y="34" class="hbg-x-pulse" style="animation-delay: 0.35s;" />
            <use href="#{{ $idPrefix }}-cross" x="442" y="34" class="hbg-x-pulse" style="animation-delay: 0.7s;" />
            <use href="#{{ $idPrefix }}-cross" x="484" y="34" class="hbg-x-pulse" style="animation-delay: 1.05s;" />
            <use href="#{{ $idPrefix }}-cross" x="526" y="34" class="hbg-x-pulse" style="animation-delay: 1.4s;" />
            <circle cx="566" cy="56" r="5.5" fill="#10B981" fill-opacity="0.32" stroke="none" />
        </g>

        <g class="hbg-strip-v1" fill="none" stroke="#FFFFFF" stroke-opacity="0.82" stroke-width="1.35">
            <circle cx="62" cy="430" r="5" fill="#10B981" fill-opacity="0.34" stroke="none" />
            <use href="#{{ $idPrefix }}-cross" x="38" y="454" class="hbg-x-pulse" style="animation-delay: 0.2s;" />
            <use href="#{{ $idPrefix }}-cross" x="38" y="496" class="hbg-x-pulse" style="animation-delay: 0.55s;" />
            <use href="#{{ $idPrefix }}-cross" x="38" y="538" class="hbg-x-pulse" style="animation-delay: 0.9s;" />
            <use href="#{{ $idPrefix }}-cross" x="38" y="580" class="hbg-x-pulse" style="animation-delay: 1.25s;" />
            <use href="#{{ $idPrefix }}-cross" x="38" y="622" class="hbg-x-pulse" style="animation-delay: 1.6s;" />
        </g>

        <g class="hbg-strip-h2" fill="none" stroke="#FFFFFF" stroke-opacity="0.82" stroke-width="1.35">
            <circle cx="1144" cy="832" r="5.5" fill="#0B6357" fill-opacity="0.22" stroke="none" />
            <use href="#{{ $idPrefix }}-cross" x="1172" y="858" class="hbg-x-pulse" style="animation-delay: 0.15s;" />
            <use href="#{{ $idPrefix }}-cross" x="1214" y="858" class="hbg-x-pulse" style="animation-delay: 0.5s;" />
            <use href="#{{ $idPrefix }}-cross" x="1256" y="858" class="hbg-x-pulse" style="animation-delay: 0.85s;" />
            <use href="#{{ $idPrefix }}-cross" x="1298" y="858" class="hbg-x-pulse" style="animation-delay: 1.2s;" />
            <use href="#{{ $idPrefix }}-cross" x="1340" y="858" class="hbg-x-pulse" style="animation-delay: 1.55s;" />
        </g>
    </svg>
</div>
