<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan DISC — {{ $attempt->participant_name }}</title>
    <style>
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; font-family: "DejaVu Sans", sans-serif, Arial, Helvetica; font-size: 11.5px; line-height: 1.5; color: #0f172a; background: #ffffff; }
        .sheet { width: 210mm; min-height: 297mm; margin: 0 auto; padding: 16mm 14mm 14mm; background: #ffffff; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2.5px solid #0f172a; padding-bottom: 8px; margin-bottom: 14px; }
        .header-left .brand { font-size: 9px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; font-weight: 700; margin-bottom: 4px; }
        .header-left h1 { font-size: 17px; margin: 0 0 3px 0; font-weight: 800; color: #0f172a; }
        .header-left .subtitle { font-size: 9.5px; color: #475569; }
        .header-right { text-align: right; }
        .header-right .label { font-size: 8.5px; text-transform: uppercase; color: #64748b; font-weight: 700; margin-bottom: 2px; }
        .header-right .profile { font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1; }
        .meta { display: flex; gap: 10px; margin-bottom: 14px; padding: 8px 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; }
        .meta-col { flex: 1; }
        .meta-label { font-size: 8px; text-transform: uppercase; color: #64748b; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 2px; }
        .meta-value { font-size: 10.5px; color: #0f172a; word-break: break-word; }
        .section-title { font-size: 11px; text-transform: uppercase; font-weight: 800; color: #0f172a; border-bottom: 1.5px solid #0f172a; padding-bottom: 3px; margin: 16px 0 10px 0; letter-spacing: 0.5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: left; font-size: 10px; }
        th { background: #f1f5f9; font-weight: 700; color: #334155; text-transform: uppercase; font-size: 8.5px; letter-spacing: 0.4px; }
        td.score-cell { text-align: center; font-weight: 700; width: 70px; }
        .dimension-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-bottom: 10px; }
        .dimension-card { border: 1px solid #cbd5e1; border-top: 3px solid #0f172a; border-radius: 5px; padding: 8px 9px; break-inside: avoid; }
        .dimension-card .code-name { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px; }
        .dimension-card .code { font-weight: 800; font-size: 11.5px; }
        .dimension-card .name { font-size: 9.5px; font-weight: 700; color: #475569; }
        .dimension-card .score { font-size: 8px; text-transform: uppercase; font-weight: 700; color: #64748b; }
        .dimension-card p { font-size: 9px; color: #334155; margin: 4px 0 0 0; }
        .pattern { border: 1px solid #cbd5e1; border-radius: 5px; padding: 9px 11px; margin-top: 4px; break-inside: avoid; }
        .pattern .pattern-title { font-weight: 800; font-size: 12px; color: #0f172a; margin-bottom: 3px; }
        .pattern .pattern-code { font-size: 8.5px; text-transform: uppercase; font-weight: 700; color: #64748b; margin-bottom: 6px; }
        .pattern p { font-size: 9.5px; color: #334155; margin: 0 0 5px 0; }
        .pattern ul { margin: 3px 0 3px 16px; padding: 0; }
        .pattern li { font-size: 9.5px; color: #334155; margin-bottom: 2px; }
        .pattern-col { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .pattern-col h4 { font-size: 9.5px; text-transform: uppercase; font-weight: 800; color: #0f172a; margin: 0 0 3px 0; letter-spacing: 0.4px; }
        .footer-note { margin-top: 16px; padding-top: 8px; border-top: 1px solid #cbd5e1; font-size: 8.5px; color: #64748b; }
        .footer-note strong { color: #0f172a; }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="header">
            <div class="header-left">
                <div class="brand">{{ $settings['site_name'] ?? 'DISC Insight' }}</div>
                <h1>Laporan Hasil Asesmen DISC</h1>
                <div class="subtitle">{{ $attempt->test->title }} (Versi {{ $result->instrument_version }} • Algoritma {{ $result->algorithm_version }})</div>
            </div>
            <div class="header-right">
                @if($result->dominant_profile)
                    <div class="label">Profil Kecenderungan Dominan</div>
                    <div class="profile">{{ $result->dominant_profile }}</div>
                @endif
            </div>
        </div>

        <div class="meta">
            <div class="meta-col"><div class="meta-label">Nama Peserta</div><div class="meta-value">{{ $attempt->participant_name }}</div></div>
            <div class="meta-col"><div class="meta-label">Email</div><div class="meta-value">{{ $attempt->participant_email ?? '-' }}</div></div>
            <div class="meta-col"><div class="meta-label">Tanggal Pelaksanaan</div><div class="meta-value">{{ $attempt->started_at?->format('d F Y, H:i') ?? '-' }}</div></div>
            <div class="meta-col"><div class="meta-label">Token Sesi</div><div class="meta-value">{{ $attempt->attempt_token }}</div></div>
        </div>

        <div class="section-title">Skor Empat Dimensi DISC</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 42%;">Dimensi</th>
                    <th class="score-cell">MOST</th>
                    <th class="score-cell">LEAST</th>
                    <th class="score-cell">CHANGE</th>
                    <th class="score-cell">Ranking (Tampilkan)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $rankingBasis = $chartData['radar'] ?? [];
                    $codes = $chartData['codes'] ?? [];
                    $most = $chartData['most'] ?? [];
                    $least = $chartData['least'] ?? [];
                    $change = $chartData['change'] ?? [];
                @endphp
                @for($i = 0; $i < count($codes); $i++)
                    @php
                        $code = $codes[$i] ?? null;
                        $dim = $dimensions->firstWhere('code', $code);
                        $color = $dim?->color_hex ?? '#0f172a';
                        $m = isset($most[$i]) ? number_format((float)$most[$i], 0, ',', '.') : '-';
                        $l = isset($least[$i]) ? number_format((float)$least[$i], 0, ',', '.') : '-';
                        $c = isset($change[$i]) ? number_format((float)$change[$i], 0, ',', '.') : '-';
                        $r = isset($rankingBasis[$i]) ? number_format((float)$rankingBasis[$i], 0, ',', '.') : '-';
                    @endphp
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:6px;">
                                <span style="display:inline-block; width:10px; height:10px; border-radius:50%; background: {{ $color }};"></span>
                                <strong>{{ $code }} — {{ $dim->name ?? '' }}</strong>
                            </div>
                        </td>
                        <td class="score-cell">{{ $m }}</td>
                        <td class="score-cell">{{ $l }}</td>
                        <td class="score-cell">{{ $c }}</td>
                        <td class="score-cell">{{ $r }}</td>
                    </tr>
                @endfor
            </tbody>
        </table>

        <div class="section-title">Interpretasi Empat Dimensi</div>
        <div class="dimension-grid">
            @foreach($dimensions as $dimension)
                @php $detail = $dimensionDetails[$dimension->code] ?? null; @endphp
                @if($detail)
                    <div class="dimension-card" style="border-top-color: {{ $dimension->color_hex }};">
                        <div class="code-name">
                            <span class="code">{{ $dimension->code }}</span>
                            <span class="score">{{ $detail['score_band'] ?? '-' }}</span>
                        </div>
                        <div class="name">{{ $dimension->name }}</div>
                        @if(!empty($detail['title']))
                            <div class="score">{{ $detail['title'] }}</div>
                        @endif
                        <p>{{ $detail['summary'] ?? $dimension->description }}</p>
                    </div>
                @endif
            @endforeach
        </div>

        @if($patternDetail && !empty($patternDetail['summary']))
        <div class="section-title">Pola Kecenderungan Perilaku</div>
        <div class="pattern">
            <div class="pattern-title">{{ $patternDetail['title'] ?? $patternDetail['name'] ?? 'Pola Kecenderungan' }}</div>
            @if(!empty($patternDetail['code']))
                <div class="pattern-code">{{ $patternDetail['code'] }}</div>
            @endif
            <p>{{ $patternDetail['summary'] }}</p>
            @if(!empty($patternDetail['decision_making']))
                <p><strong>Pengambilan Keputusan:</strong> {{ $patternDetail['decision_making'] }}</p>
            @endif
            @if(!empty($patternDetail['communication_style']))
                <p><strong>Gaya Komunikasi:</strong> {{ $patternDetail['communication_style'] }}</p>
            @endif
            <div class="pattern-col">
                <div>
                    <h4>Kekuatan</h4>
                    <ul>
                        @foreach($patternDetail['strengths'] ?? [] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h4>Tantangan</h4>
                    <ul>
                        @foreach($patternDetail['challenges'] ?? [] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @if(!empty($patternDetail['development_advice']))
                <div>
                    <h4>Saran Pengembangan</h4>
                    <ul>
                        @foreach($patternDetail['development_advice'] ?? [] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        @endif

        <div class="footer-note">
            <strong>Catatan Keterbatasan Instrumen:</strong> {{ $disclaimerText }}<br>
            Dicetak pada: {{ $generatedAt->translatedFormat('d F Y, H:i') }} • Token Sesi: {{ $attempt->attempt_token }}
        </div>
    </div>
</body>
</html>