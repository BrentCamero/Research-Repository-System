<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ResearchPdfService
{
    public function fixPdfAlignment($htmlContent)
    {
        // More comprehensive alignment fixes
        $replacements = [
            // Quill.js classes to inline styles
            'class="ql-align-center"' => 'style="text-align: center !important;"',
            'class="ql-align-right"' => 'style="text-align: right !important;"',
            'class="ql-align-justify"' => 'style="text-align: justify !important;"',
            'class="ql-align-left"' => 'style="text-align: left !important;"',
            
            // Also handle any inline styles that might be overriding
            'text-align: center;' => 'text-align: center !important;',
            'text-align: right;' => 'text-align: right !important;',
            'text-align: justify;' => 'text-align: justify !important;',
            'text-align: left;' => 'text-align: left !important;',
            
            // Handle different quote styles
            "class='ql-align-center'" => "style='text-align: center !important;'",
            "class='ql-align-right'" => "style='text-align: right !important;'",
            "class='ql-align-justify'" => "style='text-align: justify !important;'",
            "class='ql-align-left'" => "style='text-align: left !important;'",
        ];
        
        $fixedHtml = str_replace(array_keys($replacements), array_values($replacements), $htmlContent);
        
        return $fixedHtml;
    }

    public function generatePdf($researchData)
    {
        try {
            \Log::info('Starting PDF generation for research');

            // Convert array to object if needed
            if (is_array($researchData)) {
                $researchData = (object)$researchData;
            }

            // Ensure all required properties exist
            if (!isset($researchData->created_at)) {
                $researchData->created_at = now();
            }
            if (!isset($researchData->research_year)) {
                $researchData->research_year = now()->year;
            }

            // Fix alignment in content before generating PDF
            if (isset($researchData->content)) {
                $researchData->content = $this->fixPdfAlignment($researchData->content);
            }

            $data = [
                'research' => $researchData,
                'watermark' => 'Alaminos City Division Research Repository',
                'generated_at' => now()->format('F j, Y g:i A')
            ];

            \Log::info('Loading PDF view with data');

            // Generate PDF with better options for CSS
            $pdf = Pdf::loadView('research.pdf-template', $data)
                ->setPaper('a4', 'portrait')
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isRemoteEnabled', true)
                ->setOption('isPhpEnabled', true)
                ->setOption('defaultFont', 'Arial')
                ->setOption('defaultMediaType', 'all')
                ->setOption('isFontSubsettingEnabled', true);

            \Log::info('PDF generated, now saving to storage');

            // Save PDF to storage
            $filename = 'research_paper_' . time() . '_' . uniqid() . '.pdf';
            $filePath = 'research_papers/' . $filename;
            
            // Ensure directory exists
            Storage::disk('public')->makeDirectory('research_papers');
            
            // Save the PDF
            Storage::disk('public')->put($filePath, $pdf->output());
            
            \Log::info('PDF saved successfully: ' . $filePath);
            
            // Verify file was created
            if (!Storage::disk('public')->exists($filePath)) {
                throw new \Exception('PDF file was not created in storage');
            }
            
            return $filePath;

        } catch (\Exception $e) {
            \Log::error('PDF Generation Error in Service: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            throw new \Exception('PDF Generation failed: ' . $e->getMessage());
        }
    }
}