{{-- Hybrid product mockups (AL-30, approved 2026-12-26):
     real screenshot where one exists and is safe (Baseball App, SchoolBio),
     otherwise an illustrated UI drawn from the real product's layout, labels
     and own colours (repos citaCcrit / DocTotal / URPE / invitacion read as
     visual reference; AcadControl from its case description only).
     All data shown is generic: no real patient or student information.
     The terracotta-on-paper palette governs the stage and device frame;
     inside the screen the product's own colours rule. --}}
@php($slug = $project['slug'])
@php($isPhone = in_array($slug, ['citas-crit', 'baseball-app', 'partyx', 'robots-whatsapp', 'whatsapp-robots'], true))
@php($isEn = app()->getLocale() === 'en')
<div class="project-visual theme-{{ $slug }} mockup-stage {{ $isPhone ? 'is-phone' : 'is-browser' }}{{ ($detail ?? false) ? ' mockup-detail' : '' }}">
    <div class="device {{ $isPhone ? 'device-phone' : 'device-browser' }}" @unless(in_array($slug, ['baseball-app', 'digital-persona-schoolbio', 'thomas-williams', 'valvit-jewelry'], true)) aria-hidden="true" @endunless>
        @if ($isPhone)
            <span class="device-notch" aria-hidden="true"></span>
        @else
            <span class="device-bar" aria-hidden="true"><i></i><i></i><i></i></span>
        @endif
        <div class="device-screen">
        @switch($slug)
            @case('baseball-app')
                <img src="/media/projects/baseball-app/en-vivo.jpg" width="560" height="841"
                     alt="{{ $isEn ? 'Real Baseball App screen: live play-by-play scoring, Tigres vs Leones' : 'Pantalla real de Baseball App: anotación jugada a jugada en vivo, Tigres vs Leones' }}"
                     loading="{{ ($eager ?? false) ? 'eager' : 'lazy' }}" decoding="async">
                @break
            @case('digital-persona-schoolbio')
                <img src="/media/projects/schoolbio/dashboard.jpg" width="1100" height="688"
                     alt="{{ $isEn ? 'Real SchoolBio dashboard with example data' : 'Panel real de SchoolBio con datos de ejemplo' }}"
                     loading="{{ ($eager ?? false) ? 'eager' : 'lazy' }}" decoding="async">
                @break
            @case('thomas-williams')
                <img src="/media/projects/thomas-williams/home.jpg" width="1100" height="688"
                     alt="{{ $isEn ? 'Real homepage of Thomas Williams, CPA, PLLC' : 'Página principal real de Thomas Williams, CPA, PLLC' }}"
                     loading="{{ ($eager ?? false) ? 'eager' : 'lazy' }}" decoding="async">
                @break
            @case('valvit-jewelry')
                <img src="/media/projects/valvit-jewelry/home.jpg" width="1100" height="688"
                     alt="{{ $isEn ? 'Real homepage of the Valvit Jewelry online store' : 'Página principal real de la tienda Valvit Jewelry' }}"
                     loading="{{ ($eager ?? false) ? 'eager' : 'lazy' }}" decoding="async">
                @break
            @case('citas-crit')
                {{-- Mi Agenda AR (repo citaCcrit): blue #1976D2, yellow #FBC02D, purple #7B1FA2,
                     bg #F5F5F5, profile summary, PDF button, appointment cards by date. --}}
                <svg viewBox="0 0 300 630" role="presentation" focusable="false" preserveAspectRatio="xMidYMin slice">
                    <rect width="300" height="630" fill="#f5f5f5"/>
                    <rect width="300" height="30" fill="#1976d2"/>
                    <text x="16" y="20" font-size="11" font-weight="600" fill="#fff">9:41</text>
                    <rect x="196" y="62" width="88" height="26" rx="13" fill="#fbc02d"/>
                    <text x="240" y="79" text-anchor="middle" font-size="11" font-weight="700" fill="#1a1815">Mi Agenda AR</text>
                    <rect x="16" y="46" width="268" height="86" rx="16" fill="#fff"/>
                    <circle cx="50" cy="89" r="22" fill="#e3f0fb"/>
                    <circle cx="50" cy="82" r="8" fill="#1976d2"/>
                    <path d="M36 104c3-11 8-16 14-16s11 5 14 16z" fill="#1976d2"/>
                    <rect x="86" y="66" width="120" height="13" rx="6" fill="#263238"/>
                    <rect x="86" y="88" width="160" height="10" rx="5" fill="#b0bec5"/>
                    <rect x="86" y="106" width="96" height="10" rx="5" fill="#cfd8dc"/>
                    <rect x="16" y="146" width="268" height="48" rx="24" fill="#1976d2"/>
                    <rect x="52" y="162" width="16" height="18" rx="3" fill="none" stroke="#fff" stroke-width="2.5"/>
                    <text x="160" y="176" text-anchor="middle" font-size="15" font-weight="600" fill="#fff">Cargar nueva agenda PDF</text>
                    <text x="16" y="232" font-size="15" font-weight="700" fill="#263238">Próximas citas</text>
                    <text x="16" y="262" font-size="13" font-weight="600" fill="#607d8b">Lunes 12 de enero</text>
                    <rect x="16" y="276" width="268" height="92" rx="16" fill="#fff"/>
                    <rect x="32" y="292" width="48" height="48" rx="12" fill="#e3f0fb"/>
                    <circle cx="56" cy="316" r="13" fill="none" stroke="#1976d2" stroke-width="4"/>
                    <path d="M56 306v10l7 5" fill="none" stroke="#1976d2" stroke-width="4" stroke-linecap="round"/>
                    <text x="96" y="308" font-size="17" font-weight="700" fill="#263238">Terapia física</text>
                    <text x="96" y="332" font-size="13" font-weight="600" fill="#607d8b">10:00 • 50 min</text>
                    <rect x="16" y="384" width="268" height="92" rx="16" fill="#fff"/>
                    <rect x="32" y="400" width="48" height="48" rx="12" fill="#f3e5f5"/>
                    <path d="M56 408l4 9 10 1-7 7 2 10-9-5-9 5 2-10-7-7 10-1z" fill="#7b1fa2"/>
                    <text x="96" y="416" font-size="17" font-weight="700" fill="#263238">Terapia ocupacional</text>
                    <text x="96" y="440" font-size="13" font-weight="600" fill="#607d8b">11:00 • 50 min</text>
                    <rect x="16" y="492" width="268" height="52" rx="16" fill="#fff8e1"/>
                    <text x="32" y="524" font-size="13" font-weight="600" fill="#6d4c00">Te avisamos antes de cada cita</text>
                </svg>
                @break
            @case('robots-whatsapp')
            @case('whatsapp-robots')
                {{-- WhatsApp robot: generic example business and invented
                     messages only. No real customers, conversations or
                     bot phone numbers. --}}
                <svg viewBox="0 0 300 630" role="presentation" focusable="false" preserveAspectRatio="xMidYMin slice">
                    <rect width="300" height="630" fill="#ece5dd"/>
                    <rect width="300" height="64" fill="#075e54"/>
                    <circle cx="34" cy="32" r="17" fill="#25d366"/>
                    <text x="34" y="39" text-anchor="middle" font-size="16" font-weight="800" fill="#fff">R</text>
                    <text x="60" y="29" font-size="15" font-weight="700" fill="#fff">{{ $isEn ? 'Example Business' : 'Negocio Ejemplo' }}</text>
                    <text x="60" y="48" font-size="11" fill="#c8e6c9">{{ $isEn ? 'online · replies instantly' : 'en línea · responde al instante' }}</text>
                    <rect x="96" y="78" width="108" height="24" rx="8" fill="#fdf3c6"/>
                    <text x="150" y="94" text-anchor="middle" font-size="11" fill="#5b5340">{{ $isEn ? 'TODAY' : 'HOY' }}</text>
                    <path d="M18 118h168a10 10 0 0 1 10 10v44a10 10 0 0 1-10 10H28a10 10 0 0 1-10-10z" fill="#fff"/>
                    <text x="32" y="142" font-size="13" fill="#111">{{ $isEn ? 'Hi! I would like a quote' : '¡Hola! Quiero una cotización' }}</text>
                    <text x="32" y="162" font-size="13" fill="#111">{{ $isEn ? 'for my event 🎉' : 'para mi evento 🎉' }}</text>
                    <text x="188" y="176" text-anchor="end" font-size="10" fill="#8a8a8a">10:02</text>
                    <path d="M74 196h196a10 10 0 0 1 10 10v66a10 10 0 0 1-10 10H84a10 10 0 0 1-10-10z" fill="#dcf8c6"/>
                    <text x="88" y="220" font-size="13" fill="#111">{{ $isEn ? 'Of course! I can help' : '¡Claro! Te ayudo' }}</text>
                    <text x="88" y="240" font-size="13" fill="#111">{{ $isEn ? 'right away. What date' : 'al momento. ¿Para qué' }}</text>
                    <text x="88" y="260" font-size="13" fill="#111">{{ $isEn ? 'is your event?' : 'fecha es tu evento?' }}</text>
                    <text x="272" y="276" text-anchor="end" font-size="10" fill="#6a9a5b">10:02 ✓✓</text>
                    <path d="M18 296h150a10 10 0 0 1 10 10v24a10 10 0 0 1-10 10H28a10 10 0 0 1-10-10z" fill="#fff"/>
                    <text x="32" y="320" font-size="13" fill="#111">{{ $isEn ? 'Saturday, 50 guests' : 'El sábado, 50 personas' }}</text>
                    <path d="M74 354h196a10 10 0 0 1 10 10v66a10 10 0 0 1-10 10H84a10 10 0 0 1-10-10z" fill="#dcf8c6"/>
                    <text x="88" y="378" font-size="13" fill="#111">{{ $isEn ? 'Perfect. I am preparing' : 'Perfecto. Te preparo' }}</text>
                    <text x="88" y="398" font-size="13" fill="#111">{{ $isEn ? 'your quote now. If you' : 'la cotización. Si prefieres,' }}</text>
                    <text x="88" y="418" font-size="13" fill="#111">{{ $isEn ? 'prefer, a person can help.' : 'te paso con una persona.' }}</text>
                    <text x="272" y="434" text-anchor="end" font-size="10" fill="#6a9a5b">10:03 ✓✓</text>
                    <rect x="74" y="448" width="196" height="38" rx="10" fill="#fff"/>
                    <text x="172" y="472" text-anchor="middle" font-size="13" font-weight="700" fill="#128c7e">{{ $isEn ? 'See my quote' : 'Ver mi cotización' }}</text>
                    <rect x="74" y="494" width="196" height="38" rx="10" fill="#fff"/>
                    <text x="172" y="518" text-anchor="middle" font-size="13" font-weight="700" fill="#128c7e">{{ $isEn ? 'Talk to a person' : 'Hablar con una persona' }}</text>
                    <rect x="14" y="566" width="226" height="44" rx="22" fill="#fff"/>
                    <text x="32" y="594" font-size="13" fill="#8a8a8a">{{ $isEn ? 'Message' : 'Escribe un mensaje' }}</text>
                    <circle cx="266" cy="588" r="22" fill="#25d366"/>
                    <path d="M258 588l16-7-5 16-4-6z" fill="#fff"/>
                </svg>
                @break
            @case('partyx')
                {{-- PartyX invitation (repo invitacion, cumple template):
                     pink #ff3b7a, cyan #00c2ff, yellow #ffd166, welcome + countdown + RSVP. --}}
                <svg viewBox="0 0 300 630" role="presentation" focusable="false" preserveAspectRatio="xMidYMin slice">
                    <rect width="300" height="630" fill="#fff7fb"/>
                    <circle cx="36" cy="70" r="7" fill="#00c2ff"/><circle cx="262" cy="52" r="8" fill="#ffd166"/>
                    <circle cx="278" cy="150" r="6" fill="#ff3b7a"/><circle cx="24" cy="190" r="6" fill="#ffd166"/>
                    <rect x="96" y="44" width="108" height="28" rx="14" fill="#ff3b7a"/>
                    <text x="150" y="63" text-anchor="middle" font-size="12" font-weight="700" fill="#fff">¡Estás invitado!</text>
                    <text x="150" y="122" text-anchor="middle" font-size="30" font-weight="800" fill="#101010">¡Bienvenido!</text>
                    <text x="150" y="150" text-anchor="middle" font-size="13" fill="#555">Toca para entrar y disfrutar</text>
                    <text x="150" y="170" text-anchor="middle" font-size="13" fill="#555">la invitación</text>
                    <rect x="84" y="192" width="132" height="46" rx="23" fill="#101010"/>
                    <text x="150" y="221" text-anchor="middle" font-size="16" font-weight="700" fill="#fff">Entrar</text>
                    <text x="150" y="292" text-anchor="middle" font-size="15" font-weight="700" fill="#101010">Cuenta regresiva</text>
                    @foreach ([['12', 'Días', 30], ['08', 'Horas', 96], ['45', 'Min', 162], ['30', 'Seg', 228]] as [$n, $l, $x])
                        <rect x="{{ $x }}" y="310" width="54" height="64" rx="14" fill="#fff"/>
                        <text x="{{ $x + 27 }}" y="342" text-anchor="middle" font-size="20" font-weight="800" fill="#ff3b7a">{{ $n }}</text>
                        <text x="{{ $x + 27 }}" y="363" text-anchor="middle" font-size="11" fill="#777">{{ $l }}</text>
                    @endforeach
                    <rect x="36" y="404" width="228" height="52" rx="26" fill="#ff3b7a"/>
                    <text x="150" y="437" text-anchor="middle" font-size="16" font-weight="700" fill="#fff">Confirmar asistencia</text>
                    <rect x="76" y="472" width="148" height="42" rx="21" fill="none" stroke="#00c2ff" stroke-width="2.5"/>
                    <text x="150" y="499" text-anchor="middle" font-size="14" font-weight="700" fill="#0090c4">Ver detalles</text>
                </svg>
                @break
            @case('doctotal')
                {{-- DocTotal (repo DocTotal + doctotal.com.mx): blue #2563eb to indigo/violet,
                     bg #f5f7fb, sidebar, welcome header, priority appointment card. --}}
                <svg viewBox="0 0 640 408" role="presentation" focusable="false" preserveAspectRatio="xMidYMid slice">
                    <defs><linearGradient id="dt-grad" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0" stop-color="#2563eb"/><stop offset=".55" stop-color="#4f46e5"/><stop offset="1" stop-color="#7c3aed"/>
                    </linearGradient></defs>
                    <rect width="640" height="408" fill="#f5f7fb"/>
                    <rect width="132" height="400" fill="#fff"/>
                    <circle cx="38" cy="34" r="13" fill="#2563eb"/>
                    <path d="M38 27v14M31 34h14" stroke="#fff" stroke-width="4" stroke-linecap="round"/>
                    <text x="58" y="40" font-size="15" font-weight="800" fill="#0f172a">DocTotal</text>
                    @foreach ([['Dashboard', 84, true], ['Agenda', 122, false], ['Pacientes', 160, false], ['Consultas', 198, false], ['Recetas', 236, false], ['Documentos', 274, false], ['Configuración', 330, false]] as [$label, $y, $active])
                        @if ($active)<rect x="12" y="{{ $y - 24 }}" width="108" height="34" rx="10" fill="#eef4ff"/>@endif
                        <circle cx="28" cy="{{ $y - 7 }}" r="4" fill="{{ $active ? '#2563eb' : '#94a3b8' }}"/>
                        <text x="42" y="{{ $y - 2 }}" font-size="12.5" font-weight="{{ $active ? '700' : '500' }}" fill="{{ $active ? '#1d4ed8' : '#475569' }}">{{ $label }}</text>
                    @endforeach
                    <rect x="152" y="22" width="468" height="104" rx="20" fill="#fff"/>
                    <rect x="152" y="22" width="468" height="104" rx="20" fill="#2563eb" opacity=".06"/>
                    <text x="176" y="58" font-size="21" font-weight="800" fill="#0f172a">Bienvenido</text>
                    <text x="176" y="82" font-size="12.5" fill="#64748b">Aquí tienes el resumen de tu consultorio para hoy.</text>
                    <rect x="176" y="94" width="86" height="24" rx="8" fill="#fff" stroke="#bfd2ff"/>
                    <text x="219" y="110" text-anchor="middle" font-size="11" font-weight="700" fill="#1d4ed8">Ver agenda</text>
                    <rect x="272" y="94" width="92" height="24" rx="8" fill="url(#dt-grad)"/>
                    <text x="318" y="110" text-anchor="middle" font-size="11" font-weight="700" fill="#fff">+ Nueva cita</text>
                    <rect x="152" y="142" width="468" height="92" rx="20" fill="url(#dt-grad)"/>
                    <text x="176" y="172" font-size="12" font-weight="700" fill="#dbe7ff">SIGUIENTE CITA</text>
                    <text x="176" y="200" font-size="19" font-weight="800" fill="#fff">Consulta general · 10:30</text>
                    <text x="176" y="220" font-size="12" fill="#dbe7ff">Paciente programado · 30 min</text>
                    <rect x="500" y="182" width="96" height="30" rx="9" fill="#fff"/>
                    <text x="548" y="202" text-anchor="middle" font-size="11.5" font-weight="700" fill="#1d4ed8">Abrir cita</text>
                    @foreach ([['09:00', 'Consulta general'], ['12:00', 'Primera consulta'], ['16:30', 'Consulta de control']] as $i => [$time, $kind])
                        <rect x="152" y="{{ 250 + $i * 46 }}" width="468" height="38" rx="12" fill="#fff"/>
                        <text x="176" y="{{ 274 + $i * 46 }}" font-size="13" font-weight="800" fill="#0f172a">{{ $time }}</text>
                        <text x="232" y="{{ 274 + $i * 46 }}" font-size="12.5" fill="#475569">{{ $kind }}</text>
                        <circle cx="596" cy="{{ 269 + $i * 46 }}" r="5" fill="#10b981"/>
                    @endforeach
                </svg>
                @break
            @case('urpe-gestion-clinica')
                {{-- URPE (repo URPE dashboard): pink/fuchsia CTA, pink/cyan/violet stat cards,
                     "Hoy en URPE", badge "Cada paso cuenta", agenda rows. --}}
                <svg viewBox="0 0 640 408" role="presentation" focusable="false" preserveAspectRatio="xMidYMid slice">
                    <defs><linearGradient id="urpe-grad" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0" stop-color="#ec4899"/><stop offset="1" stop-color="#d946ef"/>
                    </linearGradient></defs>
                    <rect width="640" height="408" fill="#fdf7fa"/>
                    <text x="28" y="42" font-size="11" font-weight="800" letter-spacing="2" fill="#a21caf">OPERACIÓN CLÍNICA</text>
                    <text x="28" y="74" font-size="27" font-weight="800" fill="#0f172a">Hoy en URPE</text>
                    <rect x="486" y="34" width="126" height="38" rx="12" fill="url(#urpe-grad)"/>
                    <text x="549" y="58" text-anchor="middle" font-size="13" font-weight="800" fill="#fff">+ Nueva cita</text>
                    <rect x="28" y="90" width="168" height="26" rx="13" fill="#fef9c3"/>
                    <text x="112" y="108" text-anchor="middle" font-size="11.5" font-weight="800" fill="#b45309">☀ Cada paso cuenta</text>
                    @foreach ([['Citas de hoy', '#db2777', '#fdf2f8', 28], ['Pacientes activos', '#0e7490', '#ecfeff', 228], ['Terapeutas activos', '#7c3aed', '#f5f3ff', 428]] as [$label, $color, $bg, $x])
                        <rect x="{{ $x }}" y="134" width="184" height="86" rx="18" fill="{{ $bg }}"/>
                        <text x="{{ $x + 18 }}" y="162" font-size="12.5" font-weight="800" fill="{{ $color }}">{{ $label }}</text>
                        <rect x="{{ $x + 18 }}" y="176" width="52" height="24" rx="8" fill="#0f172a" opacity=".82"/>
                        <circle cx="{{ $x + 146 }}" cy="170" r="19" fill="#fff" opacity=".75"/>
                        <circle cx="{{ $x + 146 }}" cy="170" r="7" fill="{{ $color }}"/>
                    @endforeach
                    <rect x="28" y="240" width="584" height="140" rx="20" fill="#fff"/>
                    <text x="52" y="272" font-size="15" font-weight="800" fill="#0f172a">Agenda de hoy</text>
                    <text x="468" y="272" font-size="11.5" font-weight="700" fill="#a21caf">Abrir agenda clínica →</text>
                    @foreach ([['09:00', '#7c3aed', 'Estimulación temprana'], ['10:00', '#0891b2', 'Terapia física'], ['11:00', '#ec4899', 'Terapia de lenguaje']] as $i => [$time, $color, $therapy])
                        <rect x="52" y="{{ 288 + $i * 30 }}" width="5" height="22" rx="2.5" fill="{{ $color }}"/>
                        <text x="70" y="{{ 304 + $i * 30 }}" font-size="13" font-weight="800" fill="#0f172a">{{ $time }}</text>
                        <rect x="126" y="{{ 292 + $i * 30 }}" width="110" height="11" rx="5" fill="#e2e8f0"/>
                        <text x="252" y="{{ 304 + $i * 30 }}" font-size="12" font-weight="700" fill="{{ $color }}">{{ $therapy }}</text>
                        <rect x="516" y="{{ 288 + $i * 30 }}" width="72" height="22" rx="7" fill="#f5f3ff"/>
                        <text x="552" y="{{ 303 + $i * 30 }}" text-anchor="middle" font-size="10.5" font-weight="800" fill="#6d28d9">Bitácora</text>
                    @endforeach
                </svg>
                @break
            @case('acadcontrol')
                {{-- AcadControl academic control panel, recreated from Alecz's
                     reference screenshot with EVERYTHING changed: generic
                     students, round illustrative amounts, generic references,
                     no school name. Navy top bar, Alumnos/Pagos side menu,
                     "Qué revisar hoy", stat cards, income chart, alerts,
                     recent payments, payment methods, top concepts. --}}
                <svg viewBox="0 0 640 408" role="presentation" focusable="false" preserveAspectRatio="xMidYMid meet">
                    <rect width="640" height="408" fill="#f7f8fa"/>
                    <rect width="640" height="26" fill="#1d3557"/>
                    <text x="14" y="17" font-size="9" font-weight="700" fill="#fff">Inicio</text>
                    <text x="52" y="17" font-size="9" fill="#cbd5e1">Bancos</text>
                    <text x="92" y="17" font-size="9" fill="#cbd5e1">Herramientas</text>
                    <text x="150" y="17" font-size="9" font-weight="700" fill="#fff">Control Académico</text>
                    <text x="566" y="17" font-size="9" fill="#cbd5e1">Admin</text>
                    <rect y="26" width="92" height="382" fill="#fbfbfc"/>
                    <rect x="8" y="36" width="76" height="18" rx="4" fill="#fff" stroke="#e2e8f0"/>
                    <text x="14" y="48" font-size="8" fill="#94a3b8">Buscar</text>
                    <text x="10" y="74" font-size="10" font-weight="800" fill="#111827">Alumnos</text>
                    <text x="10" y="90" font-size="8.5" fill="#334155">Nuevo alumno</text>
                    <text x="10" y="104" font-size="8.5" fill="#334155">Lista de alumnos</text>
                    <text x="10" y="118" font-size="8.5" fill="#334155">Importar terceros</text>
                    <text x="10" y="142" font-size="10" font-weight="800" fill="#111827">Pagos</text>
                    <text x="10" y="158" font-size="8.5" fill="#334155">Nuevo pago</text>
                    <text x="10" y="172" font-size="8.5" fill="#334155">Lista de pagos</text>
                    <text x="10" y="186" font-size="8.5" fill="#334155">Vencidos</text>
                    <text x="10" y="200" font-size="8.5" fill="#334155">Recibos</text>
                    <text x="108" y="48" font-size="9" fill="#64748b">Control Académico</text>
                    <rect x="108" y="58" width="516" height="46" rx="10" fill="#fff" stroke="#e5e7eb"/>
                    <text x="124" y="80" font-size="14" font-weight="800" fill="#111827">Panel de control académico</text>
                    <text x="124" y="95" font-size="8.5" fill="#64748b">Resumen ejecutivo del periodo · datos de ejemplo</text>
                    <rect x="470" y="70" width="62" height="20" rx="4" fill="#fff" stroke="#d1d5db"/>
                    <text x="478" y="83" font-size="8.5" fill="#334155">Periodo</text>
                    <rect x="540" y="70" width="68" height="20" rx="4" fill="#7c6aae"/>
                    <text x="574" y="83" text-anchor="middle" font-size="8.5" font-weight="800" fill="#fff">APLICAR</text>
                    <rect x="108" y="112" width="516" height="44" rx="10" fill="#fff" stroke="#e5e7eb"/>
                    <text x="124" y="128" font-size="10" font-weight="800" fill="#111827">Qué revisar hoy</text>
                    <rect x="124" y="134" width="238" height="16" rx="5" fill="#fff7ed" stroke="#fdba74"/>
                    <text x="132" y="145" font-size="8" font-weight="700" fill="#9a3412">Dar seguimiento a alumnos vencidos</text>
                    <rect x="370" y="134" width="238" height="16" rx="5" fill="#fff7ed" stroke="#fdba74"/>
                    <text x="378" y="145" font-size="8" font-weight="700" fill="#9a3412">Revisar expedientes incompletos</text>
                    @foreach ([['Total alumnos','180','#2563eb',108],['Alumnos activos','172','#059669',240],['Alumnos vencidos','12','#dc2626',372],['Alumnos inactivos','8','#b45309',504]] as [$label,$num,$color,$x])
                        <rect x="{{ $x }}" y="164" width="120" height="52" rx="9" fill="#fff" stroke="#e5e7eb"/>
                        <rect x="{{ $x }}" y="164" width="4" height="52" rx="2" fill="{{ $color }}"/>
                        <text x="{{ $x + 12 }}" y="182" font-size="8" fill="#475569">{{ $label }}</text>
                        <text x="{{ $x + 12 }}" y="204" font-size="17" font-weight="800" fill="{{ $color }}">{{ $num }}</text>
                    @endforeach
                    @foreach ([['Ingresos hoy','$4,500','#b45309',108],['Ingresos del mes','$52,000','#059669',240],['Recibos emitidos','210','#059669',372]] as [$label,$num,$color,$x])
                        <rect x="{{ $x }}" y="224" width="120" height="52" rx="9" fill="#fff" stroke="#e5e7eb"/>
                        <rect x="{{ $x }}" y="224" width="4" height="52" rx="2" fill="{{ $color }}"/>
                        <text x="{{ $x + 12 }}" y="242" font-size="8" fill="#475569">{{ $label }}</text>
                        <text x="{{ $x + 12 }}" y="264" font-size="15" font-weight="800" fill="{{ $color }}">{{ $num }}</text>
                    @endforeach
                    <rect x="504" y="224" width="120" height="52" rx="9" fill="#fff" stroke="#e5e7eb"/>
                    <text x="516" y="242" font-size="8" font-weight="800" fill="#111827">Alertas críticas</text>
                    <text x="516" y="258" font-size="8" fill="#475569">Vencidos · 12</text>
                    <text x="516" y="270" font-size="8" fill="#475569">Expedientes · 20</text>
                    <rect x="108" y="284" width="322" height="112" rx="10" fill="#fff" stroke="#e5e7eb"/>
                    <text x="124" y="304" font-size="10" font-weight="800" fill="#111827">Ingresos por día</text>
                    @foreach ([18,30,64,44,22,12] as $i => $h)
                        <rect x="{{ 140 + $i * 42 }}" y="{{ 380 - $h }}" width="20" height="{{ $h }}" rx="3" fill="#3b82f6"/>
                    @endforeach
                    <rect x="442" y="284" width="182" height="112" rx="10" fill="#fff" stroke="#e5e7eb"/>
                    <text x="456" y="304" font-size="10" font-weight="800" fill="#111827">Pagos recientes</text>
                    @foreach ([['Alumno A','REF-001','$1,500'],['Alumno B','REF-002','$1,500'],['Alumno C','REF-003','$2,000']] as $i => [$name,$ref,$amt])
                        <text x="456" y="{{ 326 + $i * 24 }}" font-size="8.5" font-weight="700" fill="#1e3a8a">{{ $ref }}</text>
                        <text x="500" y="{{ 326 + $i * 24 }}" font-size="8.5" fill="#111827">{{ $name }}</text>
                        <text x="612" y="{{ 326 + $i * 24 }}" text-anchor="end" font-size="8.5" font-weight="700" fill="#059669">{{ $amt }}</text>
                    @endforeach
                    <text x="456" y="392" font-size="8" fill="#64748b">Efectivo · Transferencia · Tarjeta</text>
                </svg>
                @break
            @default
                <svg viewBox="0 0 640 408" role="presentation" focusable="false" preserveAspectRatio="xMidYMid slice">
                    <rect width="640" height="408" fill="#f1ebe1"/>
                    <circle cx="320" cy="200" r="86" fill="#f6e3d9"/>
                    <text x="320" y="232" text-anchor="middle" font-size="92" font-weight="700" fill="#c7502b">{{ mb_substr($project['name'], 0, 1) }}</text>
                </svg>
        @endswitch
        </div>
    </div>
</div>
