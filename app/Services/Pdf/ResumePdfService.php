<?php

namespace App\Services\Pdf;

use App\Contracts\PdfServiceInterface;
use App\Data\Pdf\GeneratePdfData;
use App\Extensions\TCPDF_Extension_Resume;
use Illuminate\Support\Facades\View;

/**
 * Generates a resume PDF document from the supplied data.
 */
class ResumePdfService implements PdfServiceInterface
{
    protected TCPDF_Extension_Resume $tcpdf;

    /**
     * Creates the PDF generator and receives the temporary image storage service.
     *
     * @param  TemporaryPdfImageStorage  $temporaryImages  Service for storing and cleaning up temporary photos.
     */
    public function __construct(
        protected readonly TemporaryPdfImageStorage $temporaryImages
    ) {
        $this->tcpdf = new TCPDF_Extension_Resume;
    }

    /**
     * Generates a resume PDF and returns the document as a string.
     *
     * @param  GeneratePdfData  $data  The data used to generate the resume.
     * @return string The PDF document contents.
     */
    public function generatePdf(
        GeneratePdfData $data
    ): string {
        try {
            $this->setMainSettings();
            $this->tcpdf->AddPage();
            $this->tcpdf->setImageScale(1);

            $html = $this->generateHtml($data);
            $this->tcpdf->writeHTML($html, true, false, true);

            return $this->tcpdf->Output(mb_strtolower($data->type).'.pdf', 'S');
        } finally {
            $this->temporaryImages->cleanup();
        }
    }

    /**
     * Sets the font, page margins, and PDF display options.
     *
     * @return void
     */
    private function setMainSettings(): void
    {
        $this->tcpdf->SetFont('cormorantgaramondmedium');
        $this->tcpdf->SetMargins(0, 10, 0);
        $this->tcpdf->SetHeaderMargin(0);
        $this->tcpdf->SetFooterMargin(0);
        $this->tcpdf->SetAutoPageBreak(true, 20);
        $this->tcpdf->setImageScale(0);
        $this->tcpdf->setPrintHeader(false);
    }

    /**
     * Renders the document's HTML representation for the PDF template.
     *
     * @param  GeneratePdfData  $data  The resume data passed to the template.
     * @return string The rendered document HTML.
     */
    private function generateHtml(
        GeneratePdfData $data
    ): string {
        return View::make('documents.'.mb_strtolower($data->type), $this->prepareData($data))->render();
    }

    /**
     * Prepares the resume attributes and related data for the template.
     *
     * @param  GeneratePdfData  $data  The source data for PDF generation.
     * @return array<string, mixed> Data made available to the document template.
     */
    private function prepareData(
        GeneratePdfData $data
    ): array {
        return [
            'type' => mb_strtolower($data->type),
            'name' => $data->name,
            'photo' => $this->temporaryImages->store($data->profilePhoto),
            'additional' => $this->getAdditionalData($data->additional),
            'phone' => $data->phone,
            'email' => $data->email,
            'country' => $data->country,
            'city' => $data->city,
            'address' => $data->address,
            'zip' => $data->zip,
            'skills' => $this->prepareSkills($data->skills),
            'experience' => $data->experience,
            'studying' => $data->studying,
            'certificates' => $data->certificates,
        ];
    }

    /**
     * Converts additional values in "key:value" format into an associative array.
     *
     * @param  array<int, string>  $additional  Additional fields in "key:value" format.
     * @return array<string, string> Additional fields keyed by their names.
     */
    private function getAdditionalData(
        array $additional = []
    ): array {
        $additional_fields = [];
        if ($additional) {
            foreach ($additional as $addValue) {
                [$key, $value] = explode(':', $addValue, 2);
                $additional_fields[$key] = $value;
            }
        }

        return $additional_fields;
    }

    /**
     * Splits a comma-separated skills string and removes empty values and surrounding whitespace.
     *
     * @param  string|null  $skills  Comma-separated skills, or null.
     * @return array<int, string> Non-empty skill names.
     */
    private function prepareSkills(
        ?string $skills
    ): array {
        if ($skills === null || trim($skills) === '') {
            return [];
        }

        return array_values(array_filter(array_map(trim(...), explode(',', $skills))));
    }

    /**
     * Adds a header cell to the current PDF page.
     *
     * @param  array<string, mixed>  $data  Header data; currently unused.
     * @return void
     */
    private function makeHeader(
        array $data
    ): void {
        $this->tcpdf->Cell(0);
    }
}
