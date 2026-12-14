<?php

namespace App\Http\Controllers\Pdf;

use App\Actions\Pdf\GeneratePdfAction;
use App\Data\Pdf\GeneratePdfData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pdf\GeneratePdfRequest;
use Symfony\Component\HttpFoundation\Response;

/**
 * Handles HTTP requests to generate a PDF document.
 */
class GeneratePdfController extends Controller
{
    /**
     * Creates the controller with the PDF generation action.
     *
     * @param  GeneratePdfAction  $action  Action that selects and runs the PDF service.
     */
    public function __construct(
        private readonly GeneratePdfAction $action
    ) {}

    /**
     * Generates a PDF from validated request data and returns it inline.
     *
     * @param  GeneratePdfRequest  $request  The validated PDF generation request.
     * @return Response The PDF response with the appropriate content headers.
     */
    public function __invoke(
        GeneratePdfRequest $request
    ): Response {
        $pdf = $this->action->execute(GeneratePdfData::fromRequest($request));

        return response($pdf)->header('Content-Type', 'application/pdf')->header(
            'Content-Disposition',
            'inline; filename="resume.pdf"'
        );
    }
}
