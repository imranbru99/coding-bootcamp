<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Stackridge will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'full-stack-cohort' => [
                'title' => 'Full-Stack Cohort',
                'summary' => 'Immersive JavaScript, APIs, and deploy labs with weekly reviews.',
                'body' => 'Stackridge logs project checkpoints so hiring partners see verified work — not seat time alone.',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80',
            ],
            'evening-track' => [
                'title' => 'Evening Track',
                'summary' => 'Part-time weeknight path for working switchers.',
                'body' => 'Evening enrollments keep attendance and homework on one student record.',
                'image' => 'https://images.unsplash.com/photo-1498050108023-c44161f42dfe?auto=format&fit=crop&w=1600&q=80',
            ],
            'mentorship-block' => [
                'title' => 'Mentorship Block',
                'summary' => 'Scheduled 1:1 code reviews with senior mentors.',
                'body' => 'Mentor hours store PR notes so the next session builds on the last.',
                'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1600&q=80',
            ],
            'career-services' => [
                'title' => 'Career Services',
                'summary' => 'Resume, portfolio, and interview coaching.',
                'body' => 'Career jobs track milestones from LinkedIn polish to offer follow-up.',
                'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1600&q=80',
            ],
            'employer-demo-day' => [
                'title' => 'Employer Demo Day',
                'summary' => 'Capstone showcases with regional hiring partners.',
                'body' => 'Demo days match portfolios to open junior roles.',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80',
            ],
            'prep-workshop' => [
                'title' => 'Prep Workshop',
                'summary' => 'Pre-cohort fundamentals for readiness.',
                'body' => 'Prep seats reduce drop risk by catching gaps before day one.',
                'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
