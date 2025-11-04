<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $research->title ?? 'Research Paper' }} - Alaminos City Division</title>
    <style>
        @page {
            margin: 2cm;
            size: A4;
        }
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            position: relative;
        }

        .watermark {
        position: fixed;
        opacity: 0.08;
        font-size: 42px;
        color: #1e40af;
        transform: rotate(-45deg);
        pointer-events: none;
        z-index: -1;
        font-weight: bold;
        text-align: center;
        width: 100%;
        left: 0;
    }
    
    .watermark-top {
        top: 25%;
    }
    
    .watermark-middle {
        top: 50%;
    }
    
    .watermark-bottom {
        top: 75%;
    }
            
        /* Fix for text alignment in PDF */
        .research-content {
            text-align: left !important; /* Force left alignment for PDF */
        }
        
        .center-text {
            text-align: center !important;
        }
        
        .right-text {
            text-align: right !important;
        }
        
        .justify-text {
            text-align: justify !important;
        }
    
        /* Your existing styles... */
        .header {
            text-align: center;
            border-bottom: 2px solid #1e40af;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .research-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #000000;
            text-align: center !important; /* Force center for title */
        }
        .abstract-section {
            margin: 20px 0;
            padding: 15px;
            background: #f8fafc;
            border-left: 4px solid #1e40af;
        }
        .content-section {
            margin: 30px 0;
        }
        .members-section {
            margin: 20px 0;
            font-style: italic;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        /* Force specific alignment classes to work in PDF */
        .ql-align-center {
            text-align: center !important;
        }
        .ql-align-right {
            text-align: right !important;
        }
        .ql-align-justify {
            text-align: justify !important;
        }
        
        /* Headings alignment */
        h1, h2, h3, h4, h5, h6 {
            text-align: left !important;
        }
        
        /* Paragraph alignment */
        p {
            text-align: left !important;
        }
    </style>
</head>
<body>
    <!-- Simple Centered Watermarks -->
<div class="watermark watermark-top">{{ $watermark ?? 'Alaminos City Division Research Repository' }}</div>
<div class="watermark watermark-middle">{{ $watermark ?? 'Alaminos City Division Research Repository' }}</div>
<div class="watermark watermark-bottom">{{ $watermark ?? 'Alaminos City Division Research Repository' }}</div>

    <!-- Header -->
    <div class="header">
        <h1>Alaminos City Division</h1>
        <h2>Research Repository System</h2>
    </div>

    <!-- Research Title -->
    <div class="research-title">
        {{ $research->title ?? 'Untitled Research' }}
    </div>

    <!-- Research ID (only show if exists) -->
    @if(isset($research->research_id) && $research->research_id)
    <div style="margin-bottom: 15px; padding: 10px; background: #f8fafc;; border-left: 4px solid #707070;">
        <strong>Research ID:</strong> {{ $research->research_id }}
    </div>
    @endif

    <!-- Author Information -->
    <div style="margin-bottom: 20px;">
        <strong>Author:</strong> {{ $research->user->name ?? 'Unknown Author' }}<br>
        <strong>School:</strong> {{ $research->user->school->name ?? 'N/A' }}<br>
        <strong>Strand:</strong> {{ $research->user->strand->name ?? 'N/A' }}<br>
        <strong>Research Year:</strong> {{ $research->research_year ?? now()->year }}<br>
        <strong>Submitted:</strong> {{ isset($research->created_at) ? $research->created_at->format('F j, Y') : now()->format('F j, Y') }}
    </div>
    @if(isset($research->adviser) && $research->adviser)
    <div style="margin-bottom: 15px;">
        <strong>Research Adviser:</strong> {{ $research->adviser->name ?? 'N/A' }}<br>
        @if(isset($research->adviser->email))
        <strong>Adviser Email:</strong> {{ $research->adviser->email }}
        @endif
    </div>
    @endif

    <!-- Research Members -->
    @if(isset($research->members) && $research->members)
    <div class="members-section">
        <strong>Research Members:</strong> {{ $research->members }}
    </div>
    @endif

    <!-- Abstract -->
    <div class="abstract-section">
        <strong>Abstract:</strong><br>
        {{ $research->abstract ?? 'No abstract provided.' }}
    </div>

    <!-- Main Content -->
    <div class="content-section">
        <div class="research-content">
            {!! $research->content ?? '<p>No content provided.</p>' !!}
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        Generated on: {{ $generated_at ?? now()->format('F j, Y g:i A') }} | Alaminos City Division Research Repository
    </div>
</body>
</html>