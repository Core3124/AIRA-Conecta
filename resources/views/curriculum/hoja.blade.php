<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Currículum - {{ $cv['name'] }}</title>
    <style>
        @page { margin: 18mm 18mm 16mm 18mm; }

        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 9.5pt;
            line-height: 1.4;
            color: #222222;
            margin: 0;
        }

        @if ($preview)
        /* Solo en la vista previa de pantalla: simula los márgenes de la hoja. */
        body { padding: 18mm; background: #ffffff; }
        @endif

        h1 {
            font-size: 20pt;
            font-weight: bold;
            margin: 0 0 6px 0;
            color: #222222;
        }

        .contacto {
            font-size: 8.5pt;
            color: #777777;
            margin: 0 0 6px 0;
        }

        h2 {
            font-size: 10pt;
            font-weight: bold;
            color: #222222;
            margin: 20px 0 10px 0;
            padding-bottom: 6px;
            border-bottom: 1px solid #cccccc;
        }

        p { margin: 0 0 4px 0; }

        .bloque { margin-bottom: 10px; page-break-inside: avoid; }
        .titulo { font-weight: bold; margin: 0 0 2px 0; }
        .normal { font-weight: normal; }
        .periodo { font-style: italic; color: #777777; font-size: 8.5pt; margin: 0 0 3px 0; }
        .detalle { color: #777777; font-size: 8.5pt; margin: 0; }
        .subtitulo { font-weight: bold; font-size: 9pt; margin: 8px 0 3px 0; }
        .etiqueta { font-weight: bold; }

        ul { margin: 2px 0 4px 0; padding-left: 18px; }
        li { margin: 0 0 2px 0; }
    </style>
</head>
<body>
    <h1>{{ $cv['name'] }}</h1>

    @if (count($cv['contact']))
        <p class="contacto">{{ implode('  |  ', $cv['contact']) }}</p>
    @endif

    @if ($cv['summary'] !== '')
        <h2>PERFIL PROFESIONAL</h2>
        <p>{!! nl2br(e($cv['summary'])) !!}</p>
    @endif

    @if (count($cv['experiences']))
        <h2>EXPERIENCIA LABORAL</h2>
        @foreach ($cv['experiences'] as $experience)
            <div class="bloque">
                <p class="titulo">{{ $experience['title'] }}@if ($experience['company'] !== '') <span class="normal">&mdash; {{ $experience['company'] }}</span>@endif</p>
                @if ($experience['period'] !== '')
                    <p class="periodo">{{ $experience['period'] }}</p>
                @endif
                @if (count($experience['functions']))
                    <ul>
                        @foreach ($experience['functions'] as $function)
                            <li>{{ $function }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    @endif

    @if (count($cv['education']))
        <h2>EDUCACIÓN</h2>
        @foreach ($cv['education'] as $item)
            <div class="bloque">
                <p class="titulo">{{ $item['title'] }}</p>
                @if ($item['detail'] !== '' || $item['period'] !== '')
                    <p class="detalle">{{ $item['detail'] }}@if ($item['detail'] !== '' && $item['period'] !== '') &nbsp;|&nbsp; @endif{{ $item['period'] }}</p>
                @endif
            </div>
        @endforeach
    @endif

    @if (count($cv['skills']) || count($cv['languages']))
        <h2>HABILIDADES Y CONOCIMIENTOS</h2>

        @if (count($cv['skills']))
            <p class="subtitulo">Habilidades:</p>
            <p>{{ implode('  •  ', $cv['skills']) }}</p>
        @endif

        @if (count($cv['languages']))
            <p class="subtitulo">Idiomas:</p>
            <ul>
                @foreach ($cv['languages'] as $language)
                    <li>{{ $language['name'] }}@if ($language['level'] !== '') ({{ $language['level'] }})@endif</li>
                @endforeach
            </ul>
        @endif
    @endif

    @if (count($cv['references']))
        <h2>REFERENCIAS</h2>
        @foreach ($cv['references'] as $reference)
            <div class="bloque">
                <p><span class="etiqueta">Nombre:</span> {{ $reference['name'] }}</p>
                @if ($reference['phone'] !== '')
                    <p><span class="etiqueta">Teléfono:</span> {{ $reference['phone'] }}</p>
                @endif
            </div>
        @endforeach
    @endif
</body>
</html>