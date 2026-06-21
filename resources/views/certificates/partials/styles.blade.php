<style>
@page {
    size: A4;
    margin: 10mm;
}

body {
    margin: 0;
    padding: 18px;
    background: #f3f5f4;
    color: #1f2933;
    direction: rtl;
    font-family: 'Tajawal', 'Amiri', serif;
}

.a4-container,
.certificate-page {
    width: 210mm;
    min-height: 297mm;
    margin: 0 auto;
    padding: 18mm 20mm 14mm;
    position: relative;
    overflow: hidden;
    box-sizing: border-box;
    background-color: #fff;
    box-shadow: 0 18px 42px rgba(13, 27, 42, 0.14);
    color: #1f2933;
    font-family: 'Tajawal', 'Amiri', serif;
}

.certificate-page::before {
    content: "";
    position: absolute;
    inset: 9mm;
    opacity: 0.26;
    pointer-events: none;
    background-image:
        linear-gradient(30deg, rgba(18, 113, 55, 0.08) 12%, transparent 12.5%, transparent 87%, rgba(18, 113, 55, 0.08) 87.5%, rgba(18, 113, 55, 0.08)),
        linear-gradient(150deg, rgba(18, 113, 55, 0.08) 12%, transparent 12.5%, transparent 87%, rgba(18, 113, 55, 0.08) 87.5%, rgba(18, 113, 55, 0.08));
    background-size: 18px 31px;
}

.certificate-page > * {
    position: relative;
    z-index: 1;
}

.doc-header,
.certificate-header {
    display: grid;
    grid-template-columns: 1fr 160px 1fr;
    align-items: center;
    gap: 18px;
    margin-bottom: 20px;
}

.header-block {
    font-size: 16px;
    line-height: 1.72;
    font-weight: 500;
}

.header-right {
    text-align: right;
}

.header-left {
    direction: ltr;
    text-align: left;
    font-weight: 700;
    letter-spacing: 0;
}

.header-center {
    text-align: center;
}

.logo-wrapper {
    width: 110px;
    height: 110px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
}

.logo-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.date,
.doc-header hr {
    display: none;
}

.official-separator {
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 4px 0 22px;
}

.official-separator::before,
.official-separator::after {
    content: "";
    height: 2px;
    flex: 1;
    background: #1f7a3e;
}

.official-separator span {
    width: 11px;
    height: 11px;
    margin: 0 10px;
    background: #1f7a3e;
    transform: rotate(45deg);
}

.certificate-title {
    margin: 0 0 8px;
    text-align: center;
}

.certificate-title h2 {
    margin: 0;
    color: #146b35;
    font-family: 'Tajawal', 'Amiri', serif;
    font-size: 38px;
    font-weight: 900;
    line-height: 1.25;
    letter-spacing: 0;
    text-decoration: none;
}

.title-ornament {
    height: 20px;
    margin: 2px auto 0;
    color: #1f7a3e;
    text-align: center;
}

.title-ornament::before,
.title-ornament::after {
    content: "";
    display: inline-block;
    width: 38px;
    height: 10px;
    border-bottom: 2px solid #1f7a3e;
    vertical-align: top;
}

.title-ornament::before {
    border-radius: 0 0 0 100%;
}

.title-ornament::after {
    border-radius: 0 0 100% 0;
}

.title-ornament span {
    display: inline-block;
    width: 8px;
    height: 8px;
    margin: 7px 8px 0;
    background: #1f7a3e;
    transform: rotate(45deg);
}

.certificate-meta-line {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 8px;
    margin: 0 0 18px;
    color: #1f2933;
    font-size: 17px;
}

.certificate-meta-line strong {
    color: #146b35;
    font-weight: 800;
}

.certificate-body,
.doc-body {
    max-width: 580px;
    min-height: 108mm;
    margin: 0 auto;
    color: #26323d;
    font-size: 18px;
    font-weight: 500;
    line-height: 1.9;
    text-align: center;
    white-space: normal;
}

.certificate-body h1,
.certificate-body h2,
.certificate-body h3 {
    display: none;
}

.certificate-body p {
    margin: 0 0 7px;
}

.certificate-body strong {
    color: #127137;
    font-weight: 800;
}

.footer-separator {
    margin: 18px 0 28px;
}

.certificate-footer {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: start;
    gap: 28mm;
    margin-top: 0;
}

.stamp-box {
    width: 48mm;
    min-height: 28mm;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    justify-self: start;
    gap: 4px;
    border: 1px dashed #1f2933;
    border-radius: 6px;
    color: #57616b;
    font-size: 14px;
}

.stamp-box i {
    color: #c5cbd0;
    font-size: 32px;
}

.stamp-box i::before {
    content: "\2696";
    font-family: serif;
}

.signature-box {
    justify-self: end;
    min-width: 68mm;
    text-align: center;
    color: #26323d;
    font-size: 15px;
}

.signature-label {
    display: block;
    margin-bottom: 6px;
    font-weight: 500;
    text-align: right;
}

.signature-mark {
    width: 54mm;
    height: 15mm;
    margin: 0 auto -1px;
    border-bottom: 2px solid #273c91;
    border-radius: 50%;
    transform: skewX(-18deg);
}

.signature-line {
    width: 54mm;
    margin: 0 auto 2px;
    padding-top: 4px;
    border-top: 1px solid #7b8490;
    color: #146b35;
    font-size: 18px;
    font-weight: 900;
}

.certificate-note {
    margin-top: 2px;
    color: #26323d;
    font-size: 14px;
}

.no-print {
    margin: 18px auto;
    text-align: center;
}

@media print {
    body {
        padding: 0;
        background: #fff;
    }

    .a4-container,
    .certificate-page {
        margin: 0;
        box-shadow: none;
        page-break-after: always;
    }

    .no-print {
        display: none !important;
    }
}
</style>
