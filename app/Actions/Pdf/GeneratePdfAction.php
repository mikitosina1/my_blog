<?php

namespace App\Actions\Pdf;

use App\Data\Pdf\GeneratePdfData;
use App\Services\Pdf\ExperiencePdfService;
use App\Services\Pdf\ResumePdfService;
use InvalidArgumentException;

/**
 * Selects the PDF service appropriate for the requested document type.
 */
class GeneratePdfAction
{
    /**
     * Generates a PDF by delegating to the service for the requested type.
     *
     * @param  GeneratePdfData  $data  The data used to generate the document.
     * @return string The generated PDF contents.
     *
     * @throws InvalidArgumentException If the requested PDF type is unsupported.
     */
    public function execute(GeneratePdfData $data): string
    {
        $serviceClass = match ($data->type) {
            'Resume' => ResumePdfService::class,
            'Experience' => ExperiencePdfService::class,
            default => throw new InvalidArgumentException('Unsupported PDF type.'),
        };

        return app($serviceClass)->generatePdf($data);
    }
}
