{{-- Flat illustration in the site palette only: paper, ink, terracotta, warm grays, beige.
     Decorative: the project name and summary sit right next to it. --}}
<div class="project-visual theme-{{ $project['slug'] }}" aria-hidden="true">
    <svg viewBox="0 0 640 400" role="presentation" focusable="false" preserveAspectRatio="xMidYMid slice">
        @switch($project['slug'])
            @case('citas-crit')
                <rect width="640" height="400" fill="#f6e3d9"/>
                <circle cx="520" cy="72" r="46" fill="#f1ebe1"/>
                <circle cx="96" cy="330" r="60" fill="#f1ebe1"/>
                <rect x="170" y="70" width="300" height="270" rx="26" fill="#fffdf9"/>
                <path d="M170 96a26 26 0 0 1 26-26h248a26 26 0 0 1 26 26v44H170z" fill="#c7502b"/>
                <rect x="222" y="48" width="16" height="48" rx="8" fill="#1a1815"/>
                <rect x="402" y="48" width="16" height="48" rx="8" fill="#1a1815"/>
                @foreach ([178, 222, 266] as $y)
                    @foreach ([212, 272, 332, 392] as $x)
                        <circle cx="{{ $x }}" cy="{{ $y }}" r="13" fill="#e7e1d6"/>
                    @endforeach
                @endforeach
                <circle cx="332" cy="222" r="24" fill="#c7502b"/>
                <path d="M321 222l8 8 15-16" fill="none" stroke="#fffdf9" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="492" cy="292" r="34" fill="#1a1815"/>
                <path d="M492 272a14 14 0 0 1 14 14c0 10 4 13 4 13h-36s4-3 4-13a14 14 0 0 1 14-14z" fill="#faf8f4"/>
                <circle cx="492" cy="308" r="5" fill="#faf8f4"/>
                <circle cx="108" cy="196" r="20" fill="#1a1815"/>
                <path d="M76 270c4-30 16-44 32-44s28 14 32 44z" fill="#c7502b"/>
                <circle cx="150" cy="214" r="15" fill="#6f6a61"/>
                <path d="M126 270c3-22 12-33 24-33s21 11 24 33z" fill="#98917f"/>
                @break
            @case('doctotal')
                <rect width="640" height="400" fill="#f1ebe1"/>
                <circle cx="96" cy="80" r="52" fill="#f6e3d9"/>
                <circle cx="548" cy="326" r="64" fill="#f6e3d9"/>
                <rect x="205" y="58" width="250" height="292" rx="24" fill="#fffdf9"/>
                <rect x="282" y="38" width="96" height="42" rx="16" fill="#1a1815"/>
                <circle cx="330" cy="59" r="9" fill="#faf8f4"/>
                <circle cx="330" cy="140" r="40" fill="#c7502b"/>
                <path d="M330 118v44M308 140h44" stroke="#fffdf9" stroke-width="13" stroke-linecap="round"/>
                <rect x="248" y="212" width="164" height="14" rx="7" fill="#e7e1d6"/>
                <rect x="248" y="244" width="126" height="14" rx="7" fill="#e7e1d6"/>
                <rect x="248" y="276" width="146" height="14" rx="7" fill="#e7e1d6"/>
                <rect x="96" y="218" width="150" height="112" rx="20" fill="#1a1815"/>
                <rect x="96" y="218" width="150" height="34" rx="17" fill="#c7502b"/>
                @foreach ([276, 302] as $y)
                    @foreach ([122, 158, 194] as $x)
                        <circle cx="{{ $x }}" cy="{{ $y }}" r="8" fill="#faf8f4" opacity=".85"/>
                    @endforeach
                @endforeach
                <circle cx="158" cy="302" r="13" fill="#c7502b"/>
                <rect x="428" y="96" width="118" height="78" rx="18" fill="#fffdf9"/>
                <circle cx="462" cy="126" r="15" fill="#98917f"/>
                <path d="M438 166c3-18 12-27 24-27s21 9 24 27z" fill="#6f6a61"/>
                <rect x="496" y="116" width="34" height="10" rx="5" fill="#e7e1d6"/>
                <rect x="496" y="136" width="26" height="10" rx="5" fill="#e7e1d6"/>
                @break
            @case('baseball-app')
                <rect width="640" height="400" fill="#f1ebe1"/>
                <circle cx="540" cy="76" r="50" fill="#f6e3d9"/>
                <path d="M320 52 512 214 320 356 128 214z" fill="#fffdf9"/>
                <path d="M320 96 462 214 320 322 178 214z" fill="none" stroke="#e7e1d6" stroke-width="10"/>
                <circle cx="320" cy="214" r="34" fill="#f6e3d9"/>
                @foreach ([[320, 52], [512, 214], [320, 356], [128, 214]] as [$x, $y])
                    <rect x="{{ $x - 13 }}" y="{{ $y - 13 }}" width="26" height="26" rx="6" transform="rotate(45 {{ $x }} {{ $y }})" fill="#1a1815"/>
                @endforeach
                <circle cx="320" cy="214" r="11" fill="#c7502b"/>
                <g transform="rotate(38 468 118)">
                    <rect x="452" y="34" width="32" height="150" rx="16" fill="#98917f"/>
                    <rect x="458" y="168" width="20" height="58" rx="10" fill="#1a1815"/>
                </g>
                <circle cx="150" cy="104" r="46" fill="#fffdf9"/>
                <path d="M122 70c16 20 16 48 0 68M178 70c-16 20-16 48 0 68" fill="none" stroke="#c7502b" stroke-width="6" stroke-linecap="round" stroke-dasharray="2 11"/>
                <rect x="96" y="292" width="150" height="62" rx="16" fill="#1a1815"/>
                <rect x="116" y="312" width="66" height="10" rx="5" fill="#faf8f4"/>
                <rect x="116" y="332" width="42" height="10" rx="5" fill="#c7502b"/>
                <circle cx="216" cy="323" r="16" fill="#c7502b"/>
                <path d="M208 323l6 6 11-12" fill="none" stroke="#fffdf9" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                @break
            @case('acadcontrol')
                <rect width="640" height="400" fill="#f6e3d9"/>
                <circle cx="92" cy="322" r="58" fill="#f1ebe1"/>
                <path d="M150 168 320 76l170 92z" fill="#1a1815"/>
                <rect x="182" y="168" width="276" height="172" rx="10" fill="#fffdf9"/>
                <circle cx="320" cy="140" r="27" fill="#faf8f4"/>
                <path d="M320 124v17l12 8" fill="none" stroke="#c7502b" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                @foreach ([216, 272, 368, 424] as $x)
                    <rect x="{{ $x - 17 }}" y="206" width="34" height="46" rx="8" fill="#e7e1d6"/>
                @endforeach
                <path d="M296 340v-64a24 24 0 0 1 48 0v64z" fill="#c7502b"/>
                <rect x="150" y="340" width="340" height="14" rx="7" fill="#98917f"/>
                <rect x="418" y="196" width="142" height="150" rx="20" fill="#fffdf9"/>
                @foreach ([232, 272, 312] as $y)
                    <circle cx="450" cy="{{ $y }}" r="13" fill="#c7502b"/>
                    <path d="M444 {{ $y }}l5 5 9-10" fill="none" stroke="#fffdf9" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="476" y="{{ $y - 6 }}" width="58" height="11" rx="5.5" fill="#e7e1d6"/>
                @endforeach
                <circle cx="104" cy="196" r="17" fill="#1a1815"/>
                <path d="M76 254c3-25 14-37 28-37s25 12 28 37z" fill="#98917f"/>
                @break
            @case('digital-persona-schoolbio')
                <rect width="640" height="400" fill="#f1ebe1"/>
                <rect x="215" y="55" width="210" height="290" rx="30" fill="#fffdf9"/>
                @foreach ([86, 66, 46, 27] as $r)
                    <path d="M{{ 320 - $r }} 215a{{ $r }} {{ $r + 18 }} 0 0 1 {{ $r * 2 }} 0" fill="none" stroke="{{ $r === 46 ? '#c7502b' : '#98917f' }}" stroke-width="9" stroke-linecap="round"/>
                @endforeach
                <path d="M320 150v105" stroke="#1a1815" stroke-width="9" stroke-linecap="round"/>
                <rect x="262" y="292" width="116" height="14" rx="7" fill="#e7e1d6"/>
                <circle cx="452" cy="292" r="36" fill="#c7502b"/>
                <path d="M436 292l12 12 22-25" fill="none" stroke="#fffdf9" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
                @break
            @case('urpe-gestion-clinica')
                <rect width="640" height="400" fill="#f6e3d9"/>
                <rect x="150" y="78" width="270" height="248" rx="24" fill="#fffdf9"/>
                <path d="M150 102a24 24 0 0 1 24-24h222a24 24 0 0 1 24 24v36H150z" fill="#1a1815"/>
                @foreach ([188, 232, 276] as $y)
                    <circle cx="196" cy="{{ $y }}" r="11" fill="#c7502b"/>
                    <rect x="224" y="{{ $y - 7 }}" width="150" height="13" rx="6.5" fill="#e7e1d6"/>
                @endforeach
                <path d="M492 262c-30-26-51-16-51 5 0 23 30 39 51 58 21-19 51-35 51-58 0-21-21-31-51-5z" fill="#c7502b"/>
                <circle cx="478" cy="118" r="24" fill="#1a1815"/>
                <path d="M436 198c5-34 20-50 42-50s37 16 42 50z" fill="#98917f"/>
                @break
            @case('partyx')
                <rect width="640" height="400" fill="#f1ebe1"/>
                @foreach ([[110, 84], [520, 70], [556, 300], [92, 306], [468, 140], [150, 180]] as [$x, $y])
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="9" fill="#c7502b" opacity=".75"/>
                @endforeach
                <rect x="180" y="92" width="280" height="216" rx="22" fill="#fffdf9"/>
                <path d="M196 116l124 92 124-92" fill="none" stroke="#e7e1d6" stroke-width="12" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="320" cy="214" r="36" fill="#c7502b"/>
                <path d="M304 214l12 12 22-25" fill="none" stroke="#fffdf9" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="252" y="272" width="136" height="12" rx="6" fill="#e7e1d6"/>
                @break
            @default
                <rect width="640" height="400" fill="#f1ebe1"/>
                <circle cx="320" cy="200" r="86" fill="#f6e3d9"/>
                <text x="320" y="232" text-anchor="middle" font-family="Inter, ui-sans-serif, system-ui, sans-serif" font-size="92" font-weight="700" fill="#c7502b">{{ mb_substr($project['name'], 0, 1) }}</text>
        @endswitch
    </svg>
</div>
