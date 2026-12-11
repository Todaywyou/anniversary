<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class AnniversaryController extends Controller
{
    /**
     * Render the dreamy Welcome Screen with the two-character meeting scene.
     */
    public function welcome(): View
    {
        return $this->renderChapter('pages.welcome', 'home');
    }

    /**
     * Render the "Our Beginning" page.
     */
    public function beginning(): View
    {
        return $this->renderChapter('pages.beginning', 'beginning');
    }

    /**
     * Render the "Our Journey" interactive scrapbook timeline page.
     */
    public function journey(): View
    {
        return $this->renderChapter('pages.journey', 'journey');
    }

    /**
     * Render the "Our Memories" polaroid scrapbook gallery page.
     */
    public function memories(): View
    {
        return $this->renderChapter('pages.memories', 'memories');
    }

    /**
     * Render the "Our Time" real-time relationship counter page.
     */
    public function ourTime(): View
    {
        return $this->renderChapter('pages.our-time', 'our-time');
    }

    /**
     * Render the "Love Games" hub page.
     */
    public function games(): View
    {
        return $this->renderChapter('pages.games', 'games', [
            'activeGame' => null,
        ]);
    }

    /**
     * Render a specific interactive mini-game within the Love Games arena.
     */
    public function game(string $game): View
    {
        $validGames = ['quiz', 'memory', 'catch', 'puzzle'];
        if (! in_array($game, $validGames, true)) {
            abort(404);
        }

        return $this->renderChapter('pages.games', 'games', [
            'activeGame' => $game,
        ]);
    }

    /**
     * Render the "A Letter For You" interactive sealed envelope page.
     */
    public function letter(): View
    {
        return $this->renderChapter('pages.letter', 'letter');
    }

    /**
     * Render the "One More Surprise" grand anniversary finale page.
     */
    public function surprise(): View
    {
        return $this->renderChapter('pages.surprise', 'surprise');
    }

    /**
     * Share centralized story configuration and chapter navigation metadata with the view.
     *
     * @param  array<string, mixed>  $extra
     */
    private function renderChapter(string $viewName, string $currentRoute, array $extra = []): View
    {
        /** @var array<string, mixed> $story */
        $story = config('anniversary');

        $chapters = $this->chapterSequence();
        $currentIndex = 0;

        foreach ($chapters as $index => $chapter) {
            if ($chapter['route'] === $currentRoute) {
                $currentIndex = $index;
                break;
            }
        }

        $previousChapter = $currentIndex > 0 ? $chapters[$currentIndex - 1] : null;
        $nextChapter = $currentIndex < count($chapters) - 1 ? $chapters[$currentIndex + 1] : null;

        return view($viewName, array_merge([
            'story' => $story,
            'chapters' => $chapters,
            'currentRoute' => $currentRoute,
            'currentChapter' => $chapters[$currentIndex],
            'previousChapter' => $previousChapter,
            'nextChapter' => $nextChapter,
        ], $extra));
    }

    /**
     * Ordered list of story chapters for navigation and seamless story progression.
     *
     * @return list<array{route: string, slug: string, label: string, short: string, number: string}>
     */
    private function chapterSequence(): array
    {
        return [
            ['route' => 'home', 'slug' => 'welcome', 'label' => 'Opening', 'short' => 'Opening', 'number' => '00'],
            ['route' => 'beginning', 'slug' => 'beginning', 'label' => 'Our Beginning', 'short' => 'Beginning', 'number' => '01'],
            ['route' => 'journey', 'slug' => 'journey', 'label' => 'Our Journey', 'short' => 'Journey', 'number' => '02'],
            ['route' => 'memories', 'slug' => 'memories', 'label' => 'Our Memories', 'short' => 'Memories', 'number' => '03'],
            ['route' => 'our-time', 'slug' => 'our-time', 'label' => 'Our Time', 'short' => 'Our Time', 'number' => '04'],
            ['route' => 'games', 'slug' => 'games', 'label' => 'Love Games', 'short' => 'Games', 'number' => '05'],
            ['route' => 'letter', 'slug' => 'letter', 'label' => 'A Letter For You', 'short' => 'Letter', 'number' => '06'],
            ['route' => 'surprise', 'slug' => 'surprise', 'label' => 'One More Surprise', 'short' => 'Surprise', 'number' => '07'],
        ];
    }
}
