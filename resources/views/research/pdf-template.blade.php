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
    
        .watermark-top { top: 25%; }
        .watermark-middle { top: 50%; }
        .watermark-bottom { top: 75%; }
    
        /* Simple image sizing */
        img {
            max-width: 100% !important;
            height: auto !important;
        }
    
        /* Your existing styles */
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
            text-align: center !important;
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
        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin: 25px 0 15px 0;
            padding-bottom: 8px;
            border-bottom: 2px solid #1e40af;
            color: #1e40af;
        }
        .members-section {
            margin: 20px 0;
            font-style: italic;
        }
    
        /* ADD THIS - Text alignment support */
        .ql-align-center {
            text-align: center !important;
        }
    
        .ql-align-right {
            text-align: right !important;
        }
    
        .ql-align-left {
            text-align: left !important;
        }
    
        .ql-align-justify {
            text-align: justify !important;
        }
    
        [style*="text-align: center"],
        [style*="text-align:center"] {
            text-align: center !important;
        }
    
        [style*="text-align: right"],
        [style*="text-align:right"] {
            text-align: right !important;
        }
    
        [style*="text-align: left"],
        [style*="text-align:left"] {
            text-align: left !important;
        }
    
        .footer {
            text-align: center;
            margin-top: 50px;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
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
    <div style="margin-bottom: 15px; padding: 10px; background: #f8fafc; border-left: 4px solid #707070;">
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

    <!-- Research Tags -->
    @if(isset($research->tags) && $research->tags && $research->tags->count() > 0)
    <div style="margin: 20px 0; padding: 15px; background: #eff6ff; border-left: 4px solid #1e40af;">
        <strong>Research Tags:</strong><br>
        @foreach($research->tags as $tag)
            <span style="display: inline-block; margin: 5px 5px 5px 0; padding: 4px 8px; background: #1e40af; color: white; font-size: 12px; border-radius: 4px;">{{ $tag->name }}</span>
        @endforeach
        <br><br>
        <span style="font-size: 11px; color: #475569;"><strong>Total Tags:</strong> {{ $research->tags->count() }} tag{{ $research->tags->count() !== 1 ? 's' : '' }}</span>
    </div>
    @endif

    <!-- Main Content with Chapter Structure -->
    <div class="content-section">
        <!-- Chapter 1: Introduction -->
        @if(isset($research->chapter1) && !empty($research->chapter1))
        <div class="section-title">CHAPTER 1: INTRODUCTION</div>
        <div class="research-content">
            {!! $research->chapter1 !!}
        </div>
        @endif

        <!-- Chapter 2: Methodology -->
        @if(isset($research->chapter2) && !empty($research->chapter2))
        <div class="section-title">CHAPTER 2: METHODOLOGY</div>
        <div class="research-content">
            {!! $research->chapter2 !!}
        </div>
        @endif

        <!-- Chapter 3: Results -->
        @if(isset($research->chapter3) && !empty($research->chapter3))
        <div class="section-title">CHAPTER 3: RESULTS</div>
        <div class="research-content">
            {!! $research->chapter3 !!}
        </div>
        @endif

        <!-- Chapter 4: Discussion -->
        @if(isset($research->chapter4) && !empty($research->chapter4))
        <div class="section-title">CHAPTER 4: DISCUSSION</div>
        <div class="research-content">
            {!! $research->chapter4 !!}
        </div>
        @endif

        <!-- Chapter 5: Conclusion -->
        @if(isset($research->chapter5) && !empty($research->chapter5))
        <div class="section-title">CHAPTER 5: CONCLUSION</div>
        <div class="research-content">
            {!! $research->chapter5 !!}
        </div>
        @endif

        <!-- References -->
        @if(isset($research->references) && !empty($research->references))
        <div class="section-title">REFERENCES</div>
        <div class="research-content">
            {!! $research->references !!}
        </div>
        @endif

        <!-- Fallback for old content format -->
        @if((!isset($research->chapter1) || empty($research->chapter1)) && isset($research->content))
        <div class="research-content">
            {!! $research->content !!}
        </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="footer">
        Generated on: {{ $generated_at ?? now()->format('F j, Y g:i A') }} | Alaminos City Division Research Repository
    </div>
</body>
</html>