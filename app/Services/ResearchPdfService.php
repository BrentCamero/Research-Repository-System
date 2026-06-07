<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ResearchPdfService
{
    // SIMPLE PRACTICAL SOLUTION: Make all images work reasonably in PDF
    private function fixImagesForPdf($htmlContent)
    {
        // Just ensure all images have proper sizing and basic alignment
        $fixedHtml = preg_replace_callback('/<img([^>]*)>/i', function($matches) {
            $imgTag = $matches[0];
            
            // Add basic styles if not present
            if (!str_contains($imgTag, 'style="')) {
                $imgTag = str_replace('<img', '<img style="max-width: 100%; height: auto;"', $imgTag);
            } elseif (!str_contains($imgTag, 'max-width')) {
                $imgTag = preg_replace('/style="([^"]*)"/', 'style="$1; max-width: 100%; height: auto;"', $imgTag);
            }
            
            // For PDF, wrap in simple centered table (DomPDF works better with tables)
            $wrappedImage = '
            <table style="width: 100%; margin: 10px 0;">
                <tr>
                    <td style="text-align: center;">
                        ' . $imgTag . '
                    </td>
                </tr>
            </table>';
            
            return $wrappedImage;
        }, $htmlContent);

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

            // Process all content sections for basic image compatibility
            $sections = ['abstract', 'chapter1', 'chapter2', 'chapter3', 'chapter4', 'chapter5', 'references'];
            foreach ($sections as $section) {
                if (isset($researchData->$section)) {
                    $researchData->$section = $this->fixImagesForPdf($researchData->$section);
                }
            }

            $data = [
                'research' => $researchData,
                'watermark' => 'Alaminos City Division Research Repository',
                'generated_at' => now()->format('F j, Y g:i A')
            ];

            \Log::info('Loading PDF view with structured sections data');

            // Generate PDF
            $pdf = Pdf::loadView('research.pdf-template', $data)
                ->setPaper('a4', 'portrait')
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isRemoteEnabled', true)
                ->setOption('defaultFont', 'Arial');

            // Save PDF to storage
            $filename = 'research_paper_' . time() . '_' . uniqid() . '.pdf';
            $filePath = 'research_papers/' . $filename;

            Storage::disk('public')->makeDirectory('research_papers');
            Storage::disk('public')->put($filePath, $pdf->output());

            \Log::info('PDF saved successfully: ' . $filePath);

            return $filePath;

        } catch (\Exception $e) {
            \Log::error('PDF Generation Error: ' . $e->getMessage());
            throw new \Exception('PDF Generation failed: ' . $e->getMessage());
        }
    }
}