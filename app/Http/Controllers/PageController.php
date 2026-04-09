<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $whyChooseUs = [
            [
                'title' => 'High Quality Photos',
                'desc' => 'We use professional cameras and lighting for the best results.'
            ],
            [
                'title' => 'Fun Props',
                'desc' => 'A wide variety of props to make your photos more fun.'
            ],
            [
                'title' => 'Instant Print',
                'desc' => 'Get your photos printed instantly on-site.'
            ]
        ];

        return view('index', compact('whyChooseUs'));
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        $packages = [
            [
                'name' => 'Basic Package',
                'price' => 'Rp 1.000.000',
                'features' => [
                    '2 Hours Session',
                    'Unlimited Photos',
                    'Softcopy Only'
                ]
            ],
            [
                'name' => 'Standard Package',
                'price' => 'Rp 2.000.000',
                'features' => [
                    '4 Hours Session',
                    'Unlimited Photos',
                    'Instant Print'
                ]
            ],
            [
                'name' => 'Premium Package',
                'price' => 'Rp 3.500.000',
                'features' => [
                    '6 Hours Session',
                    'Unlimited Photos',
                    'Instant Print + Frame'
                ]
            ]
        ];

        return view('services', compact('packages'));
    }

    public function contact()
    {
        return view('contact');
    }
}
