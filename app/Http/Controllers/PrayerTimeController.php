<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PrayerTimeController extends Controller
{
    /**
     * Get prayer times for a specific location
     */
    public function getPrayerTimes(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        try {
            // Using Al Adhan API (free prayer times API)
            $response = Http::get('https://api.aladhan.com/v1/timings', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'method' => 2, // Islamic Society of North America (ISNA)
            ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }

            return response()->json(['error' => 'Failed to fetch prayer times'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get location from coordinates
     */
    public function getLocationName(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        try {
            // Using OpenStreetMap Nominatim API (free reverse geocoding)
            $response = Http::get('https://nominatim.openstreetmap.org/reverse', [
                'format' => 'json',
                'lat' => $latitude,
                'lon' => $longitude,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $address = $data['address'] ?? [];
                
                $locationName = $address['city'] ?? $address['town'] ?? $address['village'] ?? 'Unknown Location';
                $country = $address['country'] ?? '';

                return response()->json([
                    'location' => $locationName,
                    'country' => $country,
                    'full_address' => $data['display_name'] ?? '',
                ]);
            }

            return response()->json(['error' => 'Failed to fetch location'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get Islamic wisdom quotes
     */
    public function getQuotes()
    {
        $quotes = [
            [
                'text' => 'The best of you are those who are best to their families, and I am the best among you to my family.',
                'author' => 'Prophet Muhammad (PBUH)',
                'category' => 'Family',
            ],
            [
                'text' => 'Kindness is a mark of faith, and whoever is not kind has no faith.',
                'author' => 'Prophet Muhammad (PBUH)',
                'category' => 'Compassion',
            ],
            [
                'text' => 'Knowledge is the life of the mind.',
                'author' => 'Abu Bakr',
                'category' => 'Wisdom',
            ],
            [
                'text' => 'The strong believer is better and more beloved to Allah than the weak believer.',
                'author' => 'Prophet Muhammad (PBUH)',
                'category' => 'Faith',
            ],
            [
                'text' => 'Verily, with hardship comes ease.',
                'author' => 'Quran 94:5',
                'category' => 'Encouragement',
            ],
            [
                'text' => 'Indeed, Allah is with the patient.',
                'author' => 'Quran 8:46',
                'category' => 'Patience',
            ],
            [
                'text' => 'Do not lose hope, nor be sad.',
                'author' => 'Quran 3:139',
                'category' => 'Hope',
            ],
            [
                'text' => 'The best among you are those who have the best manners and character.',
                'author' => 'Prophet Muhammad (PBUH)',
                'category' => 'Character',
            ],
            [
                'text' => 'Charity does not decrease wealth.',
                'author' => 'Prophet Muhammad (PBUH)',
                'category' => 'Charity',
            ],
            [
                'text' => 'When you seek knowledge, seek it with sincerity of intention.',
                'author' => 'Islamic Wisdom',
                'category' => 'Sincerity',
            ],
            [
                'text' => 'A kind word is charity.',
                'author' => 'Prophet Muhammad (PBUH)',
                'category' => 'Kindness',
            ],
            [
                'text' => 'He who plants dates will not harvest their fruits, yet he plants for those who will come after.',
                'author' => 'Islamic Saying',
                'category' => 'Legacy',
            ],
        ];

        return response()->json([
            'quotes' => $quotes,
        ]);
    }

    /**
     * Get announcements
     */
    public function getAnnouncements()
    {
        $announcements = [
            [
                'id' => 1,
                'title' => 'Jummah Reminder',
                'message' => 'Don\'t forget to attend Jummah prayer tomorrow at 1:00 PM',
                'type' => 'reminder',
                'priority' => 'high',
                'active' => true,
            ],
            [
                'id' => 2,
                'title' => 'Qiyam Al-Layl',
                'message' => 'Night prayers are a great way to seek Allah\'s mercy and guidance',
                'type' => 'announcement',
                'priority' => 'medium',
                'active' => true,
            ],
            [
                'id' => 3,
                'title' => 'Islamic Course',
                'message' => 'New Islamic studies course starting next week. Register now!',
                'type' => 'event',
                'priority' => 'medium',
                'active' => false,
            ],
        ];

        return response()->json([
            'announcements' => $announcements,
        ]);
    }
}
