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

        return back()->with('success', 'Thanks! Tidewell will confirm your hold shortly during open hours.');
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
            'live-bait-hold' => [
                'title' => 'Live Bait Hold',
                'summary' => 'Dawn holds for shrimp, minnows, and crabs with tank density notes.',
                'body' => 'Tidewell reserves live stock against real tank counts so charter captains are not sold empty buckets at 4:30am.',
                'image' => 'https://images.unsplash.com/photo-1498654077810-1f9cf1c4a7d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'frozen-pack-order' => [
                'title' => 'Frozen Pack Order',
                'summary' => 'Vacuum-packed shrimp, squid, and cut bait pulled from freezer lots.',
                'body' => 'Frozen packs stay lot-dated so weekend anglers get firm product, not freezer-burned leftovers.',
                'image' => 'https://images.unsplash.com/photo-1544551763-77ef2d0c0852?auto=format&fit=crop&w=1600&q=80',
            ],
            'tackle-kit' => [
                'title' => 'Coastal Tackle Kit',
                'summary' => 'Curated hook, weight, and soft-plastic kits for marsh and nearshore trips.',
                'body' => 'Kits match common Terrebonne patterns so new anglers leave with usable setups, not random pegboard picks.',
                'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80',
            ],
            'charter-pre-order' => [
                'title' => 'Charter Pre-Order',
                'summary' => 'Standing weekly holds for guide boats with invoice accounts.',
                'body' => 'Charter accounts get recurring holds, cooler notes, and invoices that match what left the dock.',
                'image' => 'https://images.unsplash.com/photo-1519708547112-622ee95aa886?auto=format&fit=crop&w=1600&q=80',
            ],
            'ice-cooler-fill' => [
                'title' => 'Ice & Cooler Fill',
                'summary' => 'Block and crushed ice with cooler top-offs for launch mornings.',
                'body' => 'Ice fills sync with bait holds so captains load once and roll.',
                'image' => 'https://images.unsplash.com/photo-1473496169904-658ba7c44d8a?auto=format&fit=crop&w=1600&q=80',
            ],
            'launch-pickup-hold' => [
                'title' => 'Launch Pickup Hold',
                'summary' => 'Timed curb pickup for anglers heading straight to the ramp.',
                'body' => 'Text when you are 10 minutes out — we bag and stage so you do not lose the tide window.',
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
