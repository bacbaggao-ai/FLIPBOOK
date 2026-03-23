<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>BAC Office - Citizen's Charter 2026 | Flipbook</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/turn.js/3/turn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #eef2f7;
            font-family: 'Inter', sans-serif;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        /* Toolbar styling */
        .toolbar {
            max-width: 1000px;
            width: 100%;
            margin-bottom: 25px;
            background: #14539a;
            border-radius: 50px;
            padding: 10px 24px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            position: sticky;
            top: 10px;
            z-index: 200;
        }
        .btn {
            background: white;
            color: #14539a;
            border: none;
            padding: 8px 20px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Inter', sans-serif;
        }
        .btn:hover {
            transform: translateY(-2px);
            background: #f0f4fa;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .btn.pdf { background: #2c7a4d; color: white; }
        .btn.pdf:hover { background: #23653e; }
        .btn.word { background: #1e6f3f; color: white; }
        .btn.word:hover { background: #155a33; }
        .btn.flip { background: #14539a; color: white; }
        .btn.flip:hover { background: #0e4380; }
        .info-badge {
            background: rgba(255,255,255,0.2);
            padding: 5px 16px;
            border-radius: 40px;
            font-size: 0.75rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Logo Upload Panel */
        .logo-panel {
            max-width: 1000px;
            width: 100%;
            margin-bottom: 20px;
            background: white;
            border-radius: 20px;
            padding: 10px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            border: 1px solid #e0e7f0;
        }
        .logo-label {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #eef3fc;
            padding: 6px 18px;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.8rem;
            color: #14539a;
        }
        #logoInput { display: none; }
        .reset-logo {
            background: #eef3fc;
            border: none;
            padding: 6px 16px;
            border-radius: 40px;
            font-size: 0.75rem;
            cursor: pointer;
            color: #14539a;
        }

        /* FLIPBOOK CONTAINER */
        .flipbook-container {
            max-width: 1000px;
            width: 100%;
            margin: 0 auto;
        }
        
        #flipbook {
            width: 880px;
            height: 620px;
            margin: 0 auto;
            position: relative;
            box-shadow: 0 20px 45px rgba(0,0,0,0.25);
            background: #ffffff;
            border-radius: 8px;
        }
        
        .page {
            background: #ffffff;
            width: 100%;
            height: 100%;
            padding: 0;
            font-family: 'Inter', sans-serif;
            position: relative;
            overflow: hidden !important;
            color: #000000;
        }
        
        /* Page inner content - NO SCROLLBAR, fully visible */
        .page-inner {
            padding: 22px 28px;
            height: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            color: #000000;
        }
        
        /* COVER PAGE - Gradient Blue */
        .cover-page {
            background: linear-gradient(135deg, #14539a 0%, #0d3166 100%);
            color: #000000;
        }
        .cover-page .page-inner {
            justify-content: center;
            text-align: center;
            color: #ffffff;
        }
        .cover-logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 25px;
        }
        .cover-logo {
            width: 120px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.95);
            border-radius: 50%;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border: 2px solid rgba(233, 233, 233, 0.3);
            overflow: hidden;
        }
        .cover-logo i {
            font-size: 65px;
            color: #14539a;
        }
        .cover-logo-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .cover-page h1 {
            font-size: 2.5rem;
            font-family: 'Poppins', sans-serif;
            color: #ffffff;
            margin-bottom: 8px;
        }
        .cover-page h2 {
            font-weight: 400;
            font-size: 1.2rem;
            color: #ffffff;
            margin-bottom: 15px;
        }
        .cover-page .year-badge {
            font-size: 1.6rem;
            font-weight: 800;
            background: rgba(255,255,255,0.2);
            display: inline-block;
            padding: 6px 28px;
            border-radius: 60px;
            margin: 15px 0;
            color: #ffffff;
        }
        .cover-page p {
            color: #ffffff;
            margin-top: 10px;
        }
        .cover-date {
            margin-top: 30px;
            font-size: 0.85rem;
            color: #ffffff;
        }
        
        /* Page Header - ALL BLACK TEXT */
        .pg-header {
            border-bottom: 3px solid #14539a;
            padding-bottom: 10px;
            margin-bottom: 15px;
            position: relative;
        }
        .pg-header h2 {
            font-size: 1.35rem;
            color: #000000;
            font-weight: 700;
        }
        .pg-header p {
            color: #4a5568;
            font-size: 0.65rem;
        }
        .pg-header .page-logo {
            position: absolute;
            right: 0;
            top: 0;
            opacity: 0.2;
            max-width: 55px;
        }
        .pg-header .page-logo img { max-width: 50px; }
        .pg-header .page-logo .default-icon { font-size: 45px; color: #14539a; }
        
        .meta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            background: #f5f7fb;
            padding: 10px 16px;
            border-radius: 14px;
            margin: 12px 0;
            border: 1px solid #e8ecf2;
        }
        .meta-tag { 
            font-weight: 700; 
            color: #000000; 
            min-width: 95px; 
            font-size: 0.75rem;
        }
        .meta-value { 
            font-size: 0.75rem;
            color: #000000;
        }
        
        /* Compact tables - all text black */
        .req-table, .process-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.68rem;
            margin: 10px 0;
        }
        .req-table th, .req-table td, .process-table th, .process-table td {
            border: 1px solid #e2e8f0;
            padding: 6px 8px;
            vertical-align: top;
            color: #000000;
        }
        .req-table th, .process-table th { 
            background: #f5f7fb; 
            font-weight: 700; 
            color: #000000;
        }
        
        .fee-badge {
            background: #f5f7fb;
            padding: 6px 12px;
            border-left: 4px solid #14539a;
            font-weight: 600;
            font-size: 0.7rem;
            display: inline-block;
            margin-top: 8px;
            color: #000000;
        }
        .page-footer {
            margin-top: auto;
            text-align: center;
            font-size: 0.55rem;
            color: #6c7a8e;
            padding-top: 12px;
        }
        
        /* Contact section compact */
        .contact-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 15px 0;
        }
        .contact-card {
            flex: 1;
            min-width: 140px;
            background: #fafafc;
            padding: 10px;
            border-radius: 12px;
            border: 1px solid #e8ecf2;
        }
        .contact-card h3 {
            color: #000000;
            font-size: 0.8rem;
            margin-bottom: 6px;
            font-weight: 700;
        }
        .contact-card p {
            font-size: 0.7rem;
            line-height: 1.3;
            color: #000000;
        }
        .info-box {
            background: #f5f7fb;
            padding: 12px;
            border-radius: 14px;
            margin: 12px 0;
            font-size: 0.7rem;
            color: #000000;
            border: 1px solid #e8ecf2;
        }
        .info-box p {
            color: #000000;
        }
        .info-box strong {
            color: #000000;
            font-weight: 700;
        }
        
        /* Navigation */
        .nav-controls {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        .nav-btn {
            background: #14539a;
            color: white;
            border: none;
            padding: 8px 22px;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.2s;
        }
        .nav-btn:hover {
            background: #0e3f73;
            transform: translateY(-2px);
        }
        
        .toast-msg {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #14539a;
            color: white;
            padding: 10px 24px;
            border-radius: 40px;
            z-index: 300;
            opacity: 0;
            transition: 0.2s;
            font-size: 0.8rem;
        }
        .progress-indicator {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #14539a;
            padding: 10px 24px;
            border-radius: 40px;
            display: none;
            z-index: 300;
            color: white;
        }
        
        @media (max-width: 950px) {
            #flipbook { width: 95%; height: 580px; transform: scale(0.98); }
            .page-inner { padding: 16px 20px; }
            .pg-header h2 { font-size: 1.2rem; }
            .cover-logo { width: 90px; height: 90px; }
            .cover-logo i { font-size: 48px; }
            .cover-page h1 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

<div class="logo-panel">
    <div style="display: flex; gap: 12px; align-items: center;">
        <i class="fas fa-stamp" style="color: #14539a;"></i>
        <span style="font-weight: 500;">Upload Logo (appears on cover & faded on pages):</span>
        <label for="logoInput" class="logo-label"><i class="fas fa-upload"></i> Upload Logo Image</label>
        <input type="file" id="logoInput" accept="image/png, image/jpeg, image/jpg, image/svg+xml, image/webp">
        <button id="resetLogoBtn" class="reset-logo"><i class="fas fa-undo"></i> Reset to Default</button>
    </div>
    <div class="info-badge" style="background:#eef3fc; color:#14539a;"><i class="fas fa-calendar-alt"></i> 2026 Edition</div>
</div>

<div class="toolbar">
    <div class="info-badge"><i class="fas fa-book-open"></i> Flipbook • 2026 Citizen's Charter</div>
    <div style="flex:1"></div>
    <button class="btn flip" id="prevBtn"><i class="fas fa-chevron-left"></i> Previous</button>
    <button class="btn flip" id="nextBtn"><i class="fas fa-chevron-right"></i> Next</button>
    <button class="btn pdf" id="exportPDFBtn"><i class="fas fa-file-pdf"></i> Export PDF</button>
    <button class="btn word" id="exportWordBtn"><i class="fas fa-file-word"></i> Export as Word</button>
    <button class="btn" id="printBtn"><i class="fas fa-print"></i> Print</button>
</div>

<div class="flipbook-container">
    <div id="flipbook">
        <!-- COVER PAGE -->
        <div class="page cover-page">
            <div class="page-inner" style="justify-content: center; text-align: center;">
                <div class="cover-logo-container">
                    <div class="cover-logo" id="coverLogoContainer">
                        <i class="fas fa-gavel" id="coverDefaultIcon" style="font-size: 65px; color: #14539a;"></i>
                        <img id="coverLogoImg" style="display: none; width: 100%; height: 100%; object-fit: cover;" alt="Agency Logo">
                    </div>
                </div>
                <h1>BAC Office</h1>
                <h2>Citizen's Charter</h2>
                <div class="year-badge">2026</div>
                <p>External Services • G2B Transactions</p>
                <div class="cover-date">
                    Bids and Awards Committee
                </div>
            </div>
        </div>
        
        <!-- PAGE 2: Request for Quotations -->
        <div class="page">
            <div class="page-inner">
                <div class="pg-header">
                    <div class="page-logo" id="logoSlot1"><div class="default-icon"><i class="fas fa-gavel"></i></div><img id="logoImg1" style="display:none;"></div>
                    <h2><i class="fas fa-file-signature"></i> Request for Quotations</h2>
                    <p>Small Value Procurement | Alternative Method</p>
                </div>
                <div class="meta-row">
                    <div><span class="meta-tag">Classification:</span><span class="meta-value"> Simple</span></div>
                    <div><span class="meta-tag">Type:</span><span class="meta-value"> G2B</span></div>
                    <div><span class="meta-tag">Who May Avail:</span><span class="meta-value"> Suppliers / Contractors</span></div>
                </div>
                <table class="req-table">
                    <thead><tr><th colspan="2">📋 REQUIREMENTS</th><th>WHERE TO SECURE</th></tr></thead>
                    <tbody>
                        <tr><td colspan="2">Mayor's Permit / Business Permit</td><td>Municipal/City Mayor's Office</td></tr>
                        <tr><td colspan="2">DTI Certificate / SEC Registration</td><td>DTI / SEC</td></tr>
                        <tr><td colspan="2">PhilGEPS Registration / Platinum</td><td>PhilGEPS Website</td></tr>
                        <tr><td colspan="2">BIR Registration (2303)</td><td>BIR</td></tr>
                        <tr><td colspan="2">Latest Income Tax Return</td><td>BIR / Accounting</td></tr>
                    </tbody>
                </table>
                <table class="process-table">
                    <thead><tr><th>CLIENT STEPS</th><th>AGENCY ACTION</th><th>FEE</th><th>TIME</th><th>RESPONSIBLE</th></tr></thead>
                    <tbody>
                        <tr><td>1. Submit requirements</td><td>Check & receive documents</td><td rowspan="2">NONE</td><td>5 min</td><td>JERICHO F. SALVADOR<br><small>BAC Secretariat</small></td></tr>
                        <tr><td>2. Get RFQs & fill logbook</td><td>Release Canvass Form</td><td>5 min</td><td>JERICHO F. SALVADOR<br><small>BAC Secretariat</small></td></tr>
                    </tbody>
                </table>
                <div class="fee-badge"><i class="fas fa-coins"></i> TOTAL FEES: NONE</div>
                <div class="page-footer">BAC Office • 2026 Citizen's Charter • Small Value Procurement</div>
            </div>
        </div>
        
        <!-- PAGE 3: Sale of Bidding Documents -->
        <div class="page">
            <div class="page-inner">
                <div class="pg-header">
                    <div class="page-logo" id="logoSlot2"><div class="default-icon"><i class="fas fa-file-contract"></i></div><img id="logoImg2" style="display:none;"></div>
                    <h2><i class="fas fa-gavel"></i> Sale of Bidding Documents</h2>
                    <p>Competitive Bidding • Public Procurement</p>
                </div>
                <div class="meta-row">
                    <div><span class="meta-tag">Classification:</span><span class="meta-value"> Simple</span></div>
                    <div><span class="meta-tag">Type:</span><span class="meta-value"> G2B</span></div>
                    <div><span class="meta-tag">Who May Avail:</span><span class="meta-value"> Bidders / Contractors</span></div>
                </div>
                <table class="req-table">
                    <thead><tr><th colspan="2">📄 REQUIREMENTS</th><th>WHERE TO SECURE</th></tr></thead>
                    <tbody>
                        <tr><td colspan="2">Special Power of Attorney (rep)</td><td>Notary Public</td></tr>
                        <tr><td colspan="2">Company Profile</td><td>Company/Firm</td></tr>
                        <tr><td colspan="2">PhilGEPS Registration (optional)</td><td>PhilGEPS</td></tr>
                    </tbody>
                </table>
                <table class="process-table">
                    <thead><tr><th>CLIENT STEPS</th><th>AGENCY ACTION</th><th>FEE</th><th>TIME</th><th>RESPONSIBLE</th></tr></thead>
                    <tbody>
                        <tr><td>1. Purchase documents</td><td>Check req, issue Order of Payment</td><td rowspan="3">Based on ABC</td><td>5 min+prep</td><td>ANGELICA M. ABUNAGAN<br><small>BAC Secretariat</small></td></tr>
                        <tr><td>2. Pay at Treasurer's Office</td><td>Process payment, issue OR</td><td>5 min</td><td>MTO Staffs</td></tr>
                        <tr><td>3. Present OR & claim</td><td>Record & release documents</td><td>3 min</td><td>ANGELICA M. ABUNAGAN<br><small>BAC Secretariat</small></td></tr>
                    </tbody>
                </table>
                <div class="fee-badge"><i class="fas fa-tag"></i> Fee based on Approved Budget for the Contract (RA 12009 IRR)</div>
                <div class="page-footer">Official Receipt required before release</div>
            </div>
        </div>
        
        <!-- PAGE 4: Contact & 2026 Information -->
        <div class="page">
            <div class="page-inner">
                <div class="pg-header">
                    <div class="page-logo" id="logoSlot3"><div class="default-icon"><i class="fas fa-address-card"></i></div><img id="logoImg3" style="display:none;"></div>
                    <h2><i class="fas fa-phone-alt"></i> BAC Office Directory</h2>
                    <p>2026 Updated Information</p>
                </div>
                <div class="contact-grid">
                    <div class="contact-card"><h3><i class="fas fa-building"></i> Address</h3><p>BAC Office, 2/F Municipal Hall<br>Government Center</p></div>
                    <div class="contact-card"><h3><i class="fas fa-phone"></i> Contact</h3><p>(02) 8123-4567<br>0917-123-4567</p></div>
                    <div class="contact-card"><h3><i class="fas fa-envelope"></i> Email</h3><p>bac@lgu.gov.ph<br>procurement@lgu.gov.ph</p></div>
                </div>
                <div class="info-box">
                    <p><i class="fas fa-calendar-check"></i> <strong>Year 2026 Updates:</strong> Fully compliant with RA 12009 (Revised GPRA) and updated Citizen's Charter guidelines.</p>
                    <p style="margin-top: 8px;"><i class="fas fa-clock"></i> Office Hours: Mon-Fri, 8:00 AM – 5:00 PM</p>
                </div>
                <div class="fee-badge" style="background:#f5f7fb;"><i class="fas fa-stamp"></i> BAC Resolution No. 2026-001 • Version 2026</div>
                <div class="page-footer">Issued January 2026 • For inquiries, contact BAC Secretariat</div>
            </div>
        </div>
    </div>
</div>

<div class="nav-controls">
    <button class="nav-btn" id="prevPageBtn"><i class="fas fa-arrow-left"></i> Previous</button>
    <span id="pageCounter" style="background:white; padding: 8px 20px; border-radius: 40px; color:#14539a; font-weight:600; box-shadow:0 1px 3px rgba(0,0,0,0.1);">Page 1 / 4</span>
    <button class="nav-btn" id="nextPageBtn">Next <i class="fas fa-arrow-right"></i></button>
</div>

<div id="toastMsg" class="toast-msg"></div>
<div id="progressIndicator" class="progress-indicator"><i class="fas fa-spinner fa-pulse"></i> Generating document...</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/turn.js/3/turn.min.js"></script>
<script>
$(document).ready(function() {
    $('#flipbook').turn({
        width: 880,
        height: 620,
        autoCenter: true,
        display: 'double',
        duration: 700,
        gradients: true,
        elevation: 40,
        when: {
            turned: function(e, page) {
                $('#pageCounter').text('Page ' + page + ' / 4');
            }
        }
    });
    $('#prevBtn, #prevPageBtn').click(function() { $('#flipbook').turn('previous'); });
    $('#nextBtn, #nextPageBtn').click(function() { $('#flipbook').turn('next'); });
    $('#pageCounter').text('Page 1 / 4');
});

// Logo Management
const logoInput = document.getElementById('logoInput');
const resetBtn = document.getElementById('resetLogoBtn');
const coverDefaultIcon = document.getElementById('coverDefaultIcon');
const coverLogoImg = document.getElementById('coverLogoImg');
const logoImgs = [
    document.getElementById('logoImg1'),
    document.getElementById('logoImg2'),
    document.getElementById('logoImg3')
];
const defaultIcons = [
    document.querySelector('#logoSlot1 .default-icon'),
    document.querySelector('#logoSlot2 .default-icon'),
    document.querySelector('#logoSlot3 .default-icon')
];
let currentLogo = null;

function updateAllLogos(dataUrl) {
    if (dataUrl) {
        coverDefaultIcon.style.display = 'none';
        coverLogoImg.style.display = 'block';
        coverLogoImg.src = dataUrl;
        logoImgs.forEach((img, idx) => {
            if (img) { img.style.display = 'block'; img.src = dataUrl; }
            if (defaultIcons[idx]) defaultIcons[idx].style.display = 'none';
        });
    } else {
        coverDefaultIcon.style.display = 'block';
        coverLogoImg.style.display = 'none';
        coverLogoImg.src = '';
        logoImgs.forEach((img, idx) => {
            if (img) img.style.display = 'none';
            if (defaultIcons[idx]) defaultIcons[idx].style.display = 'block';
        });
    }
}

logoInput.addEventListener('change', function(e) {
    if (e.target.files && e.target.files[0]) {
        const file = e.target.files[0];
        if (!file.type.match('image.*')) {
            showToast('❌ Please select an image file', 2000);
            return;
        }
        const reader = new FileReader();
        reader.onload = function(ev) {
            currentLogo = ev.target.result;
            updateAllLogos(currentLogo);
            showToast('✓ Logo applied successfully!', 1800);
        };
        reader.readAsDataURL(file);
    }
});

resetBtn.addEventListener('click', function() {
    currentLogo = null;
    updateAllLogos(null);
    logoInput.value = '';
    showToast('✓ Logo reset to default', 1200);
});

function showToast(msg, duration) {
    const toast = document.getElementById('toastMsg');
    toast.textContent = msg;
    toast.style.opacity = '1';
    setTimeout(() => { toast.style.opacity = '0'; }, duration);
}

// Helper function to create print/export container
function getPrintContainer() {
    const container = document.createElement('div');
    container.style.width = '100%';
    container.style.backgroundColor = 'white';
    container.style.maxWidth = '100%';
    const pages = document.querySelectorAll('#flipbook .page');
    pages.forEach((page) => {
        const clone = page.cloneNode(true);
        clone.classList.remove('turn-page', 'oddeven');
        clone.style.position = 'relative';
        clone.style.display = 'block';
        clone.style.width = '100%';
        clone.style.height = 'auto';
        clone.style.minHeight = 'auto';
        clone.style.marginBottom = '30px';
        clone.style.pageBreakAfter = 'always';
        clone.style.overflow = 'visible';
        clone.style.boxShadow = 'none';
        if (currentLogo) {
            clone.querySelectorAll('img').forEach(img => { 
                if (img.src && (img.id.includes('logoImg') || img.id === 'coverLogoImg')) {
                    img.src = currentLogo;
                }
            });
            clone.querySelectorAll('.default-icon').forEach(icon => icon.style.display = 'none');
        }
        container.appendChild(clone);
    });
    return container;
}

// PDF Export
const exportBtn = document.getElementById('exportPDFBtn');
const progressDiv = document.getElementById('progressIndicator');

async function exportAsPDF() {
    const printContainer = getPrintContainer();
    document.body.appendChild(printContainer);
    progressDiv.style.display = 'flex';
    progressDiv.querySelector('span').textContent = 'Generating PDF...';
    
    const opt = {
        margin: [0.5, 0.5, 0.5, 0.5],
        filename: 'BAC_Office_Citizens_Charter_2026.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2.5, useCORS: true, letterRendering: true },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    };
    
    try {
        await html2pdf().set(opt).from(printContainer).save();
        showToast('✅ PDF exported successfully!', 2500);
    } catch (err) {
        console.error(err);
        showToast('❌ PDF export failed, try Print', 2000);
    } finally {
        progressDiv.style.display = 'none';
        document.body.removeChild(printContainer);
    }
}

// Word Export
function exportAsWord() {
    const printContainer = getPrintContainer();
    const docHtml = `<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>BAC Office Citizen's Charter 2026</title>
        <style>
            body { font-family: 'Segoe UI', Arial, sans-serif; margin: 40px; background: white; }
            .page { margin-bottom: 50px; page-break-after: always; border: 1px solid #ddd; padding: 20px; border-radius: 8px; }
            .cover-page { background: linear-gradient(135deg, #14539a 0%, #0d3166 100%); color: white; text-align: center; padding: 60px 40px; }
            .cover-logo-container { text-align: center; margin-bottom: 30px; }
            .cover-logo { width: 120px; height: 120px; margin: 0 auto; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; overflow: hidden; }
            .cover-logo img { width: 100%; height: 100%; object-fit: cover; }
            .cover-logo i { font-size: 60px; color: #14539a; }
            .cover-page h1 { font-size: 2.5rem; margin: 20px 0 10px; }
            .cover-page .year-badge { font-size: 1.8rem; background: rgba(255,255,255,0.2); display: inline-block; padding: 8px 30px; border-radius: 50px; margin: 20px 0; }
            .pg-header { border-bottom: 3px solid #14539a; margin-bottom: 20px; padding-bottom: 10px; }
            .pg-header h2 { color: #14539a; }
            .meta-row { background: #f5f7fb; padding: 12px; border-radius: 12px; margin: 15px 0; display: flex; gap: 20px; flex-wrap: wrap; }
            table { width: 100%; border-collapse: collapse; margin: 15px 0; }
            th, td { border: 1px solid #ddd; padding: 8px; vertical-align: top; }
            th { background: #f5f7fb; }
            .fee-badge { background: #fef7e6; padding: 8px 15px; border-left: 4px solid #14539a; display: inline-block; margin: 10px 0; }
            .contact-grid { display: flex; gap: 20px; flex-wrap: wrap; margin: 20px 0; }
            .contact-card { flex: 1; background: #fafafc; padding: 15px; border-radius: 12px; border: 1px solid #e0e7f0; }
            .info-box { background: #f5f7fb; padding: 15px; border-radius: 12px; margin: 15px 0; }
            .page-footer { text-align: center; margin-top: 30px; color: #6c7a8e; font-size: 0.7rem; }
        </style>
    </head>
    <body>${printContainer.innerHTML}</body>
    </html>`;
    
    const blob = new Blob([docHtml], { type: 'application/msword' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.href = url;
    link.download = 'BAC_Office_Citizens_Charter_2026.doc';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
    showToast('✅ Word document exported!', 3000);
}

exportBtn.addEventListener('click', exportAsPDF);
document.getElementById('exportWordBtn').addEventListener('click', exportAsWord);
document.getElementById('printBtn').addEventListener('click', function() {
    const printContainer = getPrintContainer();
    document.body.appendChild(printContainer);
    window.print();
    setTimeout(() => { document.body.removeChild(printContainer); }, 500);
});
</script>

<div style="text-align: center; margin-top: 20px; font-size: 0.7rem; color: #6c7a8e;">
    <i class="fas fa-book"></i> <strong>Interactive Flipbook 2026</strong> — Click and drag corners to flip pages like a real book.<br>
    <i class="fas fa-image"></i> <strong>Upload Your Logo:</strong> Click "Upload Logo Image" to place your agency logo in the center of the cover.<br>
    <i class="fas fa-file-pdf"></i> <strong>Export Options:</strong> PDF (best for sharing) | Word (DOC) for editing in Microsoft Word
</div>
</body>
</html>
