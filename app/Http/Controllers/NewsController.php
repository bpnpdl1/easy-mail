<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $locale = app()->getLocale();
        $posts = collect($this->posts())
            ->map(function ($post) use ($locale) {
                $t = $post['translations'][$locale] ?? $post['translations'][config('easy-locale.default', 'np')] ?? [];

                return [
                    'slug' => $post['slug'],
                    'title' => $t['title'] ?? '',
                    'excerpt' => $t['excerpt'] ?? '',
                    'image' => $post['image'],
                ];
            });

        return view('news.index', [
            'posts' => $posts,
        ]);
    }

    public function show(string $slug): View
    {
        $locale = app()->getLocale();
        $post = collect($this->posts())->firstWhere('slug', $slug);
        if (! $post) {
            throw new NotFoundHttpException;
        }
        $t = $post['translations'][$locale] ?? $post['translations'][config('easy-locale.default', 'np')] ?? [];

        return view('news.show', [
            'title' => $t['title'] ?? '',
            'body' => $t['body'] ?? '',
            'image' => $post['image'],
        ]);
    }

    private function posts(): array
    {
        return [
            [
                'slug' => 'ai-revolution',
                'image' => 'https://images.unsplash.com/photo-1495020689067-958852a7765e?w=1200&h=600&fit=crop',
                'translations' => [
                    'en' => [
                        'title' => 'AI Revolution Transforms Software Development',
                        'excerpt' => 'New AI tools change how developers code and debug.',
                        'body' => 'Artificial Intelligence is reshaping the development lifecycle—boosting productivity, enabling smarter code completion, and speeding delivery across teams.',
                    ],
                    'np' => [
                        'title' => 'एआई क्रान्तिले सफ्टवेयर विकास रूपान्तरण',
                        'excerpt' => 'नयाँ एआई उपकरणले कोड लेखन र डिबग गर्ने तरिका बदले।',
                        'body' => 'कृत्रिम बुद्धिमत्ताले विकास चक्रलाई रूपान्तरण गर्दै—उत्पादकता बढाउँदै, स्मार्ट कोड कम्प्लिसन सम्भव बनाउँदै, र डेलिभरीलाई तीव्र बनाउँदै।',
                    ],
                ],
            ],
            [
                'slug' => 'markets-growth',
                'image' => 'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?w=1200&h=600&fit=crop',
                'translations' => [
                    'en' => [
                        'title' => 'Global Markets Show Strong Growth',
                        'excerpt' => 'Indices reach new highs with sustained recovery.',
                        'body' => 'Markets around the world rallied as investors responded to positive economic indicators, signaling steady confidence.',
                    ],
                    'np' => [
                        'title' => 'विश्व बजारमा मजबुत वृद्धि',
                        'excerpt' => 'दिगो सुधारसँगै सूचकांक नयाँ उचाइमा।',
                        'body' => 'सकारात्मक आर्थिक सूचकहरूप्रति लगानीकर्ताको प्रतिक्रिया देखिँदै विश्व बजारहरू उकालो लागेका छन्, जसले स्थिर आत्मविश्वास जनाउँछ।',
                    ],
                ],
            ],
            [
                'slug' => 'film-festival',
                'image' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?w=1200&h=600&fit=crop',
                'translations' => [
                    'en' => [
                        'title' => 'Film Festival Showcases Independent Cinema',
                        'excerpt' => 'Emerging filmmakers present innovative storytelling.',
                        'body' => 'The festival highlights bold voices and new perspectives, celebrating creators from diverse backgrounds.',
                    ],
                    'np' => [
                        'title' => 'चलचित्र महोत्सवले स्वतन्त्र सिनेमाको प्रदर्शन',
                        'excerpt' => 'उदीयमान निर्माताले नवप्रवर्तनशील कथावाचन देखाए।',
                        'body' => 'महोत्सवले साहसी आवाज र नयाँ दृष्टिकोणलाई प्रकाशमा ल्याउँदै, विविध पृष्ठभूमिका सिर्जनाकारीलाई सम्मान गर्छ।',
                    ],
                ],
            ],
        ];
    }
}
