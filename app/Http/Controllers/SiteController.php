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

        return back()->with('success', 'Thanks! Lumenrest will follow up within one business day.');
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
            'sleep-consult' => [
                'title' => 'Sleep Consult',
                'summary' => 'Intake for snoring, daytime sleepiness, and insomnia pathways.',
                'body' => 'Lumenrest clarifies whether home testing, in-lab referral, or behavioral therapy is the right first step.',
                'image' => 'https://images.unsplash.com/photo-1541781774489-74e69bce4298?auto=format&fit=crop&w=1600&q=80',
            ],
            'home-sleep-test' => [
                'title' => 'Home Sleep Apnea Test',
                'summary' => 'Guided HSAT kit pickup with coaching on sensor placement.',
                'body' => 'Kits are logged to the patient job so returns, downloads, and interpretation stay on one timeline.',
                'image' => 'https://images.unsplash.com/photo-1511295742362-92cda1c5443d?auto=format&fit=crop&w=1600&q=80',
            ],
            'in-lab-referral' => [
                'title' => 'In-Lab Study Referral',
                'summary' => 'Coordination when full polysomnography is the better tool.',
                'body' => 'We package clinical notes for partner labs so nights are not wasted on incomplete orders.',
                'image' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80',
            ],
            'cpap-onboarding' => [
                'title' => 'CPAP Onboarding',
                'summary' => 'Machine setup, pressure start, and first-week adherence coaching.',
                'body' => 'Onboarding visits include mask options and a follow-up window before compliance questions pile up.',
                'image' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80',
            ],
            'mask-refit' => [
                'title' => 'Mask Refit Clinic',
                'summary' => 'Leak fixes and interface swaps when comfort kills adherence.',
                'body' => 'Refits update the DME record so supplies and invoices match what the patient actually uses.',
                'image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1600&q=80',
            ],
            'insomnia-cbti' => [
                'title' => 'Insomnia CBT-I Pathway',
                'summary' => 'Structured behavioral sessions for insomnia without jumping to gadgets.',
                'body' => 'CBT-I plans track sleep diaries and session goals inside the ERP case file.',
                'image' => 'https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
