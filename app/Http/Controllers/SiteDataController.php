<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Faq;
use App\Models\Guide;
use App\Models\Review;
use App\Models\Tour;
use App\Models\TransferRoute;
use Illuminate\Http\JsonResponse;

class SiteDataController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'contact' => [
                'whatsappDe' => '+49 176 87338564',
                'whatsappDeDigits' => '4917687338564',
                'whatsappEg' => '+20 102 238 8594',
                'whatsappEgDigits' => '201022388594',
                'phoneOffice' => '+20 109 921 1918',
                'email' => 'kontakt@wow-tour.de',
                'emailAlt' => 'kontakt@wow-ausfluege.de',
                'domain' => 'wow-tour.de',
                'address' => '16 Makadi Resort, Makadi Bay, Red Sea, Ägypten',
                'register' => 'Registernr. 47425 · Steuernr. 5/11039/555/3/2',
                'slogan' => 'We do with love',
            ],
            'pickupRegions' => [
                ['slug' => 'hurghada', 'de' => 'Hurghada', 'en' => 'Hurghada', 'ar' => 'الغردقة'],
                ['slug' => 'el-gouna', 'de' => 'El Gouna', 'en' => 'El Gouna', 'ar' => 'الجونة'],
                ['slug' => 'sahl-hasheesh', 'de' => 'Sahl Hasheesh', 'en' => 'Sahl Hasheesh', 'ar' => 'سهل حشيش'],
                ['slug' => 'makadi-bay', 'de' => 'Makadi Bay', 'en' => 'Makadi Bay', 'ar' => 'مكادي باي'],
                ['slug' => 'soma-bay', 'de' => 'Soma Bay', 'en' => 'Soma Bay', 'ar' => 'سوما باي'],
                ['slug' => 'safaga-hafen', 'de' => 'Safaga & Hafen', 'en' => 'Safaga & Port', 'ar' => 'سفاجا والميناء'],
                ['slug' => 'el-quseir', 'de' => 'El Quseir', 'en' => 'El Quseir', 'ar' => 'القصير'],
                ['slug' => 'marsa-alam', 'de' => 'Marsa Alam', 'en' => 'Marsa Alam', 'ar' => 'مرسى علم'],
                ['slug' => 'kairo', 'de' => 'Kairo', 'en' => 'Cairo', 'ar' => 'القاهرة'],
            ],
            'tours' => Tour::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'destinations' => Destination::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'transfers' => TransferRoute::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'reviews' => Review::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get(),
            'faqs' => Faq::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get(),
            'guides' => Guide::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function showTour(string $slug): JsonResponse
    {
        $tour = Tour::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return response()->json($tour);
    }

    public function showDestination(string $slug): JsonResponse
    {
        $destination = Destination::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return response()->json($destination);
    }
}
