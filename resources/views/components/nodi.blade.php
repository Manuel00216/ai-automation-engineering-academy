@props(['glasses' => false])

{{-- Nodi, the course robot: original artwork, always moving unless the device asks for less motion. --}}
<svg viewBox="20 0 260 336" aria-hidden="true" {{ $attributes->class('overflow-visible') }}>
    <ellipse class="nd-shadow" cx="150" cy="324" rx="76" ry="10" fill="#1E1B4B" opacity="0.16" />
    <g class="nd-float"><g class="nd-sway">
        <g class="nd-antenna">
            <path d="M150 52V24" stroke="#1E1B4B" stroke-width="7" stroke-linecap="round" />
            <circle class="nd-ring" cx="150" cy="18" r="11" fill="none" stroke="#F59E0B" stroke-width="3" />
            <circle class="nd-pulse" cx="150" cy="18" r="11" fill="#FFD84D" stroke="#1E1B4B" stroke-width="4" />
        </g>
        <g class="nd-swing">
            <path d="M98 222L62 252" stroke="#4338CA" stroke-width="18" stroke-linecap="round" />
            <circle cx="60" cy="254" r="15" fill="#4338CA" stroke="#FFFFFF" stroke-width="6" />
        </g>
        <g class="nd-wave">
            <path d="M206 222L262 200" stroke="#4338CA" stroke-width="18" stroke-linecap="round" />
            <circle cx="266" cy="198" r="16" fill="#4338CA" stroke="#FFFFFF" stroke-width="6" />
        </g>
        <g class="nd-legl"><rect x="112" y="272" width="30" height="34" rx="14" fill="#4338CA" stroke="#FFFFFF" stroke-width="6" /></g>
        <g class="nd-legr"><rect x="158" y="272" width="30" height="34" rx="14" fill="#4338CA" stroke="#FFFFFF" stroke-width="6" /></g>
        <rect x="92" y="190" width="116" height="92" rx="34" fill="#6366F1" stroke="#FFFFFF" stroke-width="8" />
        <path d="M122 232h22l12 20h22" stroke="#FFFFFF" stroke-width="6" fill="none" />
        <path class="flow-run" pathLength="100" d="M122 232h22l12 20h22" stroke="#FFD84D" stroke-width="12" fill="none" />
        <circle cx="120" cy="232" r="9" fill="#FFFFFF" />
        <circle cx="180" cy="252" r="9" fill="#FFD84D" />
        <circle cx="62" cy="122" r="18" fill="#FFFFFF" stroke="#4338CA" stroke-width="10" />
        <circle cx="238" cy="122" r="18" fill="#FFFFFF" stroke="#4338CA" stroke-width="10" />
        <rect x="66" y="50" width="168" height="144" rx="52" fill="#4338CA" stroke="#FFFFFF" stroke-width="8" />
        <rect x="86" y="74" width="128" height="98" rx="34" fill="#EEF2FF" />
        <g class="nd-look"><g class="nd-blink">
            <circle cx="122" cy="112" r="14" fill="#1E1B4B" />
            <circle cx="178" cy="112" r="14" fill="#1E1B4B" />
            <circle cx="127" cy="107" r="4.5" fill="#FFFFFF" />
            <circle cx="183" cy="107" r="4.5" fill="#FFFFFF" />
        </g></g>
        <path d="M128 142Q150 162 172 142" stroke="#1E1B4B" stroke-width="7" stroke-linecap="round" fill="none" />
        <circle cx="103" cy="143" r="9" fill="#F9A8D4" />
        <circle cx="197" cy="143" r="9" fill="#F9A8D4" />
        @if ($glasses)
            <circle cx="122" cy="112" r="25" fill="none" stroke="#1E1B4B" stroke-width="6" />
            <circle cx="178" cy="112" r="25" fill="none" stroke="#1E1B4B" stroke-width="6" />
            <path d="M147 110h6" stroke="#1E1B4B" stroke-width="6" />
        @endif
    </g></g>
</svg>
