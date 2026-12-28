<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'language' => ['required', 'in:de,en,fr,ar'],
            'guest_name' => ['required', 'string', 'max:150'],
            'guest_email' => ['nullable', 'email', 'max:190'],
            'guest_phone' => ['nullable', 'string', 'max:60'],
            'region' => ['nullable', 'string', 'max:100'],
            'hotel' => ['nullable', 'string', 'max:200'],
            'item_requested' => ['required', 'string', 'max:255'],
            'preferred_date' => ['nullable', 'date'],
            'guests_count' => ['required', 'integer', 'min:1', 'max:30'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'channel' => ['required', 'in:form,whatsapp,email'],
            'gclid' => ['nullable', 'string', 'max:120'],
            'utm_source' => ['nullable', 'string', 'max:100'],
            'utm_medium' => ['nullable', 'string', 'max:100'],
            'utm_campaign' => ['nullable', 'string', 'max:150'],
            'utm_term' => ['nullable', 'string', 'max:150'],
            'landing_page' => ['nullable', 'string', 'max:255'],
            'estimated_value_eur' => ['nullable', 'integer', 'min:0', 'max:50000'],
        ]);

        if ($validated['channel'] === 'form' && empty($validated['guest_email']) && empty($validated['guest_phone'])) {
            return response()->json([
                'message' => 'Please provide at least an email address or a phone/WhatsApp number.',
                'errors' => [
                    'guest_email' => ['Please provide an email address or phone/WhatsApp number.'],
                ],
            ], 422);
        }

        $referenceCode = sprintf('WT-%s-%04d', now()->format('Y'), random_int(1000, 9999));

        $inquiry = Inquiry::create([
            ...$validated,
            'reference_code' => $referenceCode,
            'status' => 'new',
        ]);

        return response()->json([
            'saved' => true,
            'reference_code' => $inquiry->reference_code,
            'inquiry' => $inquiry,
        ], 201);
    }
}
