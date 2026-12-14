<?php

namespace App\Contracts;

use App\Data\Pdf\GeneratePdfData;

/**
 * Defines the contract for services that generate PDF documents.
 */
interface PdfServiceInterface
{
    /**
     * Generates a PDF document from the supplied data.
     *
     * @param  GeneratePdfData  $data  The data used to generate the document.
     * @return string The generated PDF contents.
     */
    public function generatePdf(GeneratePdfData $data): string;
}
