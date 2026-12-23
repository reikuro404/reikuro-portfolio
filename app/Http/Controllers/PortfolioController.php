<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    private function loadPage(string $slug): array
    {
        $path = resource_path("data/pages/{$slug}.json");
        abort_unless(File::exists($path), 404);

        return json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
    }

    private function caseStudies(): array
    {
        return [
            'vela' => [
                'slug' => 'vela',
                'title' => 'Vela — Live Video Wallpaper Engine',
                'tag' => 'Rust · Windows · D3D11VA',
                'year' => '2026',
                'summary' => 'Weightless Rust live video wallpaper engine for Windows using ~15 MB RAM, hardware D3D11VA decoding, smart auto-pause, and multi-monitor drag & drop.',
                'repo' => 'https://github.com/reikuro404/vela',
                'stack' => ['Rust', 'D3D11VA', 'Win32 API', 'GPU Decode'],
                'highlights' => [
                    'Hardware-accelerated video decode keeping RAM usage around ~15 MB.',
                    'Automatic playback pause when fullscreen apps or games are active.',
                    'Native multi-monitor placement with drag-and-drop media loading.',
                ],
            ],
            'snag' => [
                'slug' => 'snag',
                'title' => 'Snag — Hover-to-Grab Asset Downloader',
                'tag' => 'JavaScript · Browser Extension',
                'year' => '2026',
                'summary' => 'Fast hover-to-grab and bulk browser asset downloader for images, videos, 3D models, fonts, SVGs, and Lottie animations.',
                'repo' => 'https://github.com/reikuro404/snag',
                'stack' => ['JavaScript', 'Chrome APIs', 'DOM Inspector', 'ZIP Export'],
                'highlights' => [
                    'Instant hover inspector that detects images, SVGs, videos, and webfonts.',
                    'One-click bulk asset extraction with clean filtering by asset type.',
                    'Zero-bloat architecture built for designers and front-end developers.',
                ],
            ],
            'studio-kinetix' => [
                'slug' => 'studio-kinetix',
                'title' => 'Studio Kinetix',
                'tag' => 'Web · Motion · Editorial',
                'year' => '2026',
                'summary' => 'High-FPS creative studio web experience focused on scroll choreography, editorial typography, and tactile micro-interactions.',
                'repo' => 'https://github.com/reikuro404/studio-kinetix',
                'stack' => ['HTML/CSS', 'Vanilla JS', 'RAF Physics', 'GPU Transforms'],
                'highlights' => [
                    '60–120 FPS transform-only animations avoiding layout thrash.',
                    'Editorial typography pairing and high-contrast grid architecture.',
                    'Responsive across desktop and mobile viewports.',
                ],
            ],
            'devglim' => [
                'slug' => 'devglim',
                'title' => 'DevGlim — Independent Product Studio',
                'tag' => 'Laravel · React · Technical SEO',
                'year' => '2026',
                'summary' => 'Full-stack web engineering, custom UI/UX design systems, and technical SEO delivered remotely for founders and creative teams.',
                'repo' => 'https://github.com/reikuro404',
                'stack' => ['Laravel', 'React', 'Vite', 'Technical SEO'],
                'highlights' => [
                    'End-to-end delivery from Figma/sketch to production deployment.',
                    'Sub-second perceived loads with Core Web Vitals optimization.',
                    'Clean REST/Blade/React architectures tailored per client.',
                ],
            ],
        ];
    }

    public function home(): View
    {
        return view('portfolio', ['pageData' => $this->loadPage('home')]);
    }

    public function webDeveloper(): View
    {
        return view('portfolio', ['pageData' => $this->loadPage('web-developer')]);
    }

    public function appDeveloper(): View
    {
        return view('portfolio', ['pageData' => $this->loadPage('app-developer')]);
    }

    public function uiUxDesigner(): View
    {
        return view('portfolio', ['pageData' => $this->loadPage('ui-ux-designer')]);
    }

    public function graphicDesigner(): View
    {
        return view('portfolio', ['pageData' => $this->loadPage('graphic-designer')]);
    }

    public function photographer(): View
    {
        return view('portfolio', ['pageData' => $this->loadPage('photographer')]);
    }

    public function legal(): View
    {
        return view('portfolio', ['pageData' => $this->loadPage('legal')]);
    }

    public function projects(): View
    {
        $repos = Cache::remember('reikuro_github_repos', 3600, function () {
            try {
                $resp = Http::withHeaders(['User-Agent' => 'Reikuro404-Portfolio'])
                    ->timeout(5)
                    ->get('https://api.github.com/users/reikuro404/repos?sort=updated&per_page=8');
                return $resp->ok() ? $resp->json() : [];
            } catch (\Throwable $e) {
                return [];
            }
        });

        return view('projects', [
            'pageData' => [
                'slug' => 'projects',
                'title' => 'Case Studies & Builds — REIKURO404',
                'description' => 'Featured case studies and open-source repositories by Reikuro404 at DevGlim.',
            ],
            'studies' => $this->caseStudies(),
            'repos' => is_array($repos) ? $repos : [],
        ]);
    }

    public function project(string $slug): View
    {
        $studies = $this->caseStudies();
        abort_unless(isset($studies[$slug]), 404);
        $study = $studies[$slug];

        return view('project-detail', [
            'pageData' => [
                'slug' => 'projects',
                'title' => $study['title'] . ' — REIKURO404',
                'description' => $study['summary'],
            ],
            'study' => $study,
            'others' => array_filter($studies, fn ($k) => $k !== $slug, ARRAY_FILTER_USE_KEY),
        ]);
    }

    public function services(): View
    {
        return view('services', [
            'pageData' => [
                'slug' => 'services',
                'title' => 'Services & Packages — REIKURO404',
                'description' => 'Freelance coding, UI/UX design, and technical SEO packages by Reikuro404.',
            ],
        ]);
    }

    public function story(): View
    {
        return view('my-story', [
            'pageData' => [
                'slug' => 'story',
                'title' => 'My Story — REIKURO404',
                'description' => 'From a computer science classroom to working for myself: the story behind Reikuro404 and DevGlim.',
            ],
        ]);
    }

    public function contact(): View
    {
        return view('contact', [
            'pageData' => [
                'slug' => 'contact',
                'title' => 'Contact — REIKURO404',
                'description' => 'Tell Reikuro404 what you need built: websites, iOS apps, UI/UX and brand design. Replies by email.',
            ],
        ]);
    }

    public function enquiries(Request $request): View
    {
        $pass = config('app.admin_password');
        abort_unless($pass, 404);
        abort_unless(hash_equals($pass, (string) $request->getPassword()), 401, '', ['WWW-Authenticate' => 'Basic']);

        $storePath = storage_path('app/enquiries.jsonl');
        $items = File::exists($storePath)
            ? array_reverse(array_map(fn ($l) => json_decode($l, true), file($storePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)))
            : [];

        return view('enquiries', [
            'pageData' => [
                'slug' => 'enquiries',
                'title' => 'Client Enquiries — REIKURO404',
                'description' => 'Submitted project enquiries.',
            ],
            'enquiries' => $items,
        ]);
    }

    public function submitContact(Request $request): JsonResponse
    {
        // Hidden "website" field: people never fill it, bots do. Pretend it worked and store nothing.
        if ($request->filled('website')) {
            return response()->json(['ok' => true, 'message' => 'Enquiry received. Thank you!']);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:200'],
            'phone' => ['nullable', 'string', 'max:60'],
            'company' => ['nullable', 'string', 'max:160'],
            'service' => ['nullable', 'string', 'max:120'],
            'budget' => ['nullable', 'string', 'max:120'],
            'currency' => ['nullable', 'string', 'max:20'],
            'timeline' => ['nullable', 'string', 'max:120'],
            'for' => ['nullable', 'string', 'max:120'],
            'project' => ['required', 'string', 'max:4000'],
        ]);

        // One line per enquiry, appended under a lock: concurrent posts can't overwrite each other.
        file_put_contents(storage_path('app/enquiries.jsonl'), json_encode(array_merge($validated, [
            'submitted_at' => now()->toIso8601String(),
            'ip' => $request->ip(),
        ]), JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND | LOCK_EX);

        return response()->json([
            'ok' => true,
            'message' => 'Enquiry received. Thank you!',
        ]);
    }
}
