<?php

namespace App\Services\Pdf;

use App\Contracts\PdfServiceInterface;
use App\Data\Pdf\GeneratePdfData;
use App\Extensions\TCPDF_Extension_Resume;

/**
 * Generates a PDF document containing work experience information.
 */
class ExperiencePdfService implements PdfServiceInterface
{
    protected TCPDF_Extension_Resume $tcpdf;

    /**
     * Creates a PDF generator for the work experience document.
     *
     * @return void
     */
    public function __construct()
    {
        $this->tcpdf = new TCPDF_Extension_Resume;
    }

    /**
     * Generates the PDF document and returns its contents.
     *
     * @param  GeneratePdfData  $data  The document data, including its type.
     * @return string The generated PDF document contents.
     */
    public function generatePdf(
        GeneratePdfData $data
    ): string {
        $this->tcpdf->AddPage();
        $this->tcpdf->SetFont('times', 'B', 16);
        $this->tcpdf->Cell(40, 10, $data->type);

        return $this->tcpdf->Output($data->type.'.pdf', 'S'); // I to S
    }
}
