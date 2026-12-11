<?php

namespace Tests\Feature;

use Tests\TestCase;

class AnniversaryPagesTest extends TestCase
{
    public function test_welcome_page_renders_required_story_elements(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Every Love Story Is Beautiful, But Ours Is My Favorite')
            ->assertSee('Open Our Story')
            ->assertSee('/audio/our-love-story.wav');
    }

    public function test_all_story_chapters_return_successful_responses(): void
    {
        $routes = [
            '/beginning' => 'It All Started With You',
            '/journey' => 'The First Meeting',
            '/memories' => 'Our Memories',
            '/our-time' => 'Every Second With You Is Worth Remembering.',
            '/games' => 'How Well Do You Know Me?',
            '/games/quiz' => 'How Well Do You Know Me?',
            '/games/memory' => 'Memory Match',
            '/games/catch' => 'Catch The Hearts',
            '/games/puzzle' => 'Our Love Puzzle',
            '/letter' => 'A Letter For You',
            '/surprise' => 'There Is One More Thing',
        ];

        foreach ($routes as $uri => $expectedText) {
            $this->get($uri)
                ->assertOk()
                ->assertSee($expectedText);
        }
    }

    public function test_invalid_game_slug_returns_not_found(): void
    {
        $this->get('/games/invalid-game')->assertNotFound();
    }
}
