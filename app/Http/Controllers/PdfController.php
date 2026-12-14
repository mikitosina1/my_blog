<?php

namespace App\Http\Controllers;

use App\Services\Pdf\ExperiencePdfService;
use App\Services\Pdf\ResumePdfService;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Handles PDF generation requests using the selected PDF service.
 */
class PdfController extends Controller
{
    /**
     * Resolves the PDF service based on the request type and returns its document.
     *
     * @param  Request  $request  The request containing the PDF type and generation data.
     * @return Application|Response|\Illuminate\Contracts\Foundation\Application|ResponseFactory
     *         The generated PDF response.
     *
     * @throws BindingResolutionException
     *
     * @see ExperiencePdfService
     * @see ResumePdfService
     */
    public function generatePdf(
        Request $request
    ): Application|Response|\Illuminate\Contracts\Foundation\Application|ResponseFactory {
        $pdfService = app()->make('App\\Services\\'.$request->input('type').'PdfService');
        $pdfContent = $pdfService->generatePdf($request);

        return response($pdfContent)->header('Content-Type', 'application/pdf');
    }
}
