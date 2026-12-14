<?php

namespace App\Data\Pdf;

use App\Http\Requests\Pdf\GeneratePdfRequest;

/**
 * Holds validated input values used to generate a PDF document.
 */
class GeneratePdfData
{
    /**
     * Creates a PDF data transfer object.
     *
     * @param  string  $type  The requested document type.
     * @param  string  $name  The person's name shown in the document.
     * @param  string|null  $phone  The optional phone number.
     * @param  string  $email  The email address shown in the document.
     * @param  string  $country  The country shown in the document.
     * @param  string  $city  The city shown in the document.
     * @param  string  $address  The street address shown in the document.
     * @param  string  $zip  The postal code shown in the document.
     * @param  mixed  $profilePhoto  The optional uploaded profile photo.
     * @param  string|null  $skills  The optional comma-separated skills.
     * @param  array<int|string, mixed>  $additional  Additional document fields.
     * @param  array<int|string, mixed>  $experience  Work experience entries.
     * @param  array<int|string, mixed>  $studying  Education entries.
     * @param  array<int|string, mixed>  $certificates  Certificate entries.
     */
    public function __construct(
        public readonly string $type,
        public readonly string $name,
        public readonly ?string $phone,
        public readonly string $email,
        public readonly string $country,
        public readonly string $city,
        public readonly string $address,
        public readonly string $zip,
        public readonly mixed $profilePhoto,
        public readonly ?string $skills,
        public readonly array $additional,
        public readonly array $experience,
        public readonly array $studying,
        public readonly array $certificates,
    ) {
    }

    /**
     * Creates the data object from validated request input.
     *
     * @param  GeneratePdfRequest  $request  The validated PDF generation request.
     * @return self The populated PDF data object.
     */
    public static function fromRequest(GeneratePdfRequest $request): self
    {
        return new self(
            type: $request->validated('type'), name: $request->validated('name'),
            phone: $request->validated('phone'), email: $request->validated('email'),
            country: $request->validated('country'), city: $request->validated('city'),
            address: $request->validated('address'), zip: $request->validated('zip'),
            profilePhoto: $request->file('profile_photo'), skills: $request->validated('skills'),
            additional: $request->validated('additional', []), experience: $request->validated('experience', []),
            studying: $request->validated('studying', []), certificates: $request->validated('certificates', []),
        );
    }
}
