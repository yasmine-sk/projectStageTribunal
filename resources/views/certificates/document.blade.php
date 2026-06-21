@php
    $certificateNumber = $certificateNumber ?? ($certificate->id ?? '----');
    $documentDate = $documentDate ?? (isset($certificate) && $certificate->generated_at ? $certificate->generated_at->format('d/m/Y') : now()->format('d/m/Y'));
    $logoPath = $logoPath ?? asset('images/logo.webp');
    $courtName = \App\Models\Setting::get('court_name', 'سيدي قاسم');
    $chiefName = \App\Models\Setting::get('chief_name', 'رئيس كتابة الضبط');
    $certificateTitle = $certificateType->name ?? ($certificate->certificateType->name ?? 'شهادة');
    $bodyContent = (string) ($content ?? ($certificate->content ?? ($slot ?? '')));
    $bodyContent = preg_replace('/<h[1-3][^>]*>.*?<\/h[1-3]>/su', '', $bodyContent);
@endphp

<div class="a4-container certificate-page">
    <div class="doc-header certificate-header">
        <div class="header-right header-block">
            <p style="margin:0; font-weight:700">المملكة المغربية</p>
            <p style="margin:0">وزارة العدل</p>
            <p style="margin:0">المحكمة الابتدائية بـ {{ $courtName }}</p>
            <p style="margin:0">النيابة العامة</p>
        </div>

        <div class="header-center">
            <div class="logo-wrapper">
                <img src="{{ $logoPath }}" alt="شعار المملكة المغربية">
            </div>
            <p class="date" style="margin-top:8px; font-size:12px">{{ $documentDate }}</p>
        </div>

        <div class="header-left header-block">
            <p style="margin:0">ⵜⴰⴳⵍⴷⵉⵜ ⵏ ⵍⵎⵖⵔⵉⴱ</p>
            <p style="margin:0; font-weight:700">ROYAUME DU MAROC</p>
            <p style="margin:0">MINISTÈRE DE LA JUSTICE</p>
            <p style="margin:0">TRIBUNAL DE PREMIÈRE INSTANCE</p>
        </div>

        <hr>
    </div>

    <div class="official-separator" aria-hidden="true"><span></span></div>

    <div class="certificate-title">
        <h2>{{ $certificateTitle }}</h2>
        <div class="title-ornament" aria-hidden="true">
            <span></span>
        </div>
    </div>

    <div class="certificate-meta-line">
        <span>التاريخ:</span>
        <strong>{{ $documentDate }}</strong>
    </div>

    <div class="certificate-body doc-body">
        {!! $bodyContent !!}
    </div>

    <div class="official-separator footer-separator" aria-hidden="true"><span></span></div>

    <div class="certificate-footer">
        <div class="stamp-box">
            <span>مكان الختم</span>
            <i class="fas fa-balance-scale" aria-hidden="true"></i>
        </div>

        <div class="signature-box">
            <span class="signature-label">إمضاء رئيس كتابة الضبط:</span>
            <div class="signature-mark" aria-hidden="true"></div>
            <div class="signature-line">{{ $chiefName }}</div>
            <div class="certificate-note">نسخة أصلية صالحة للاستخدام الإداري</div>
        </div>
    </div>
</div>
