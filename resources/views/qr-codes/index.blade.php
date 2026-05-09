@extends('layouts.app')
@section('title', 'QR Codes – TendeRushQ')
@push('styles')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<style>
.qr-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:24px;margin-top:24px;}
.qr-card{background:var(--card);border-radius:20px;padding:28px;text-align:center;box-shadow:0 4px 20px #0001;}
.qr-dept{font-size:1.4rem;font-weight:800;margin-bottom:4px;}
.qr-label{font-size:.82rem;color:var(--muted);margin-bottom:16px;}
.qr-box{display:inline-block;padding:12px;background:#fff;border-radius:12px;margin-bottom:12px;}
.qr-url{font-size:.7rem;color:var(--muted);word-break:break-all;max-width:200px;margin:0 auto;}
.lan-note{background:var(--card);border-radius:12px;padding:14px 18px;font-size:.82rem;color:var(--muted);margin-bottom:8px;border-left:4px solid #2980b9;}
@media print{header,nav,.screen-only{display:none!important;}body{background:#fff!important;}}
</style>
@endpush
@section('content')

<div class="greeting screen-only">
    <h2><i class="fa-solid fa-qrcode"></i> Department QR Codes</h2>
    <p>Patients scan these QR codes to reach the self-registration kiosk for each department.</p>
    <div class="lan-note">
        <i class="fa-solid fa-wifi"></i>
        QR codes use your <strong>network address</strong>
        (<code>{{ $baseUrl }}</code>) so any device on the same Wi-Fi can scan and open them.
        Set <code>LAN_IP</code> in <code>.env</code> to override the host when running locally.
    </div>
    <button onclick="window.print()" class="btn-main" style="margin-top:8px;">
        <i class="fa-solid fa-print"></i> Print All QR Codes
    </button>
</div>

@php $deptColors=['ER'=>'#e74c3c','OPD'=>'#2980b9','Pedia'=>'#27ae60']; @endphp
<div class="qr-grid">
@foreach($tokens as $t)
@php
    $dc  = $deptColors[$t->department->code] ?? '#8e44ad';
    // Build QR URL using the LAN-aware base URL, not Laravel's route() helper
    // (which would produce localhost — useless for remote scanning)
    $url = $baseUrl . route('qr.register', $t->token, false);
@endphp
<div class="qr-card">
    <div class="qr-dept" style="color:{{ $dc }};">{{ $t->department->code }}</div>
    <div class="qr-label">{{ $t->department->label }}</div>
    <div class="qr-box" id="qr-{{ $t->department->code }}"></div>
    <div class="qr-url">{{ $url }}</div>
    <a href="{{ $url }}" target="_blank" class="btn-action btn-edit"
       style="display:inline-block;margin-top:10px;font-size:.78rem;padding:6px 14px;">
        <i class="fa-solid fa-arrow-up-right-from-square"></i> Open Link
    </a>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new QRCode(document.getElementById("qr-{{ $t->department->code }}"), {
                text: "{{ addslashes($url) }}",
                width: 180, height: 180,
                colorDark: "#000", colorLight: "#fff",
                correctLevel: QRCode.CorrectLevel.H
            });
        });
    </script>
</div>
@endforeach
</div>
@endsection
