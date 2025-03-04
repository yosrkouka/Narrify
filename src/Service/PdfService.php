<?php

namespace App\Service;

use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\HttpFoundation\Response;

class PdfService
{
    private $domPdf;

    public function __construct()
    {
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Garamond');

        $this->domPdf = new Dompdf($pdfOptions);
    }

    public function generateResponsePDF($html, $filename = 'output.pdf'): Response
    {
        // Load the HTML into Dompdf
        $this->domPdf->loadHtml($html);
        
        // Render the PDF (first pass)
        $this->domPdf->render();
        
        // Create a response with the generated PDF content
        $response = new Response($this->domPdf->output());
        
        // Set the headers to indicate a PDF file and force a download
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');
        
        // Return the response to the user
        return $response;
    }
    
}
