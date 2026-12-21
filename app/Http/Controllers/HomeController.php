<?php

namespace App\Http\Controllers;

use App\Models\CategoriaServicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // Obtener reseñas de Google (con cache de 24 horas)
        $reviews = $this->getGoogleReviews();
        
        // Pasar los datos a la vista
        return view('home', compact('reviews'));
    }

    /**
     * Propuesta de rediseño (página aparte, no indexada).
     * Usa los mismos servicios, reseñas y la misma reserva que el sitio actual.
     */
    public function rediseno()
    {
        $reviews = $this->getGoogleReviews();

        $categorias = CategoriaServicio::query()
            ->where('estado', 'activo')
            ->with(['servicios' => fn ($q) => $q->where('estado', 'activo')->orderBy('precio')])
            ->orderBy('nombre')
            ->get()
            ->filter(fn ($c) => $c->servicios->isNotEmpty())
            ->values();

        return view('rediseno', compact('reviews', 'categorias'));
    }
    
    private function getGoogleReviews()
    {
        // Usar cache para no exceder límites de API
        return Cache::remember('google_reviews_v2', 86400, function () {
            
            $apiKey = env('GOOGLE_PLACES_API_KEY');
            $placeId = env('GOOGLE_PLACE_ID'); // También lo pondremos en .env
            
            // Si no hay API key configurada, retornar datos de respaldo
            if (!$apiKey || !$placeId) {
                return $this->getFallbackReviews();
            }
            
            try {
                // Llamada a Places API (nueva)
                $response = Http::get("https://places.googleapis.com/v1/places/{$placeId}", [
                    'key' => $apiKey,
                    'fields' => 'reviews,rating,userRatingCount',
                ]);
                
                if ($response->successful()) {
                    $data = $response->json();
                    
                    return [
                        'average_rating' => $data['rating'] ?? config('resenas.calificacion'),
                        'total_ratings' => $data['userRatingCount'] ?? config('resenas.total'),
                        'reviews' => array_map(function($review) {
                            return [
                                'text' => $review['text']['text'] ?? 'Excelente servicio',
                                'author' => $review['authorAttribution']['displayName'] ?? 'Cliente',
                                'rating' => $review['rating'] ?? 5,
                                'relativeTime' => $review['relativePublishTimeDescription'] ?? 'hace unos días',
                            ];
                        }, $data['reviews'] ?? [])
                    ];
                }
                
                // Si falla, retornar datos de respaldo
                return $this->getFallbackReviews();
                
            } catch (\Exception $e) {
                // Log del error para debugging
                \Log::error('Error al obtener reseñas de Google: ' . $e->getMessage());
                return $this->getFallbackReviews();
            }
        });
    }
    
    /** Reseñas reales de Google guardadas en config/resenas.php (sin API). */
    private function getFallbackReviews()
    {
        $c = config('resenas');

        return [
            'average_rating' => (float) $c['calificacion'],
            'total_ratings'  => (int) $c['total'],
            'url'            => $c['url'],
            'reviews'        => array_map(fn ($r) => [
                'text'         => $r['texto'],
                'author'       => $r['autor'],
                'rating'       => $r['estrellas'],
                'relativeTime' => $r['cuando'],
            ], $c['resenas']),
        ];
    }
}