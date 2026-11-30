<?php

declare(strict_types=1);

use Awcodes\BadgeableColumn\Tests\Fixtures\Livewire\InfolistPage;
use Awcodes\BadgeableColumn\Tests\TestCase;
use Workbench\App\Models\Post;

use function Pest\Livewire\livewire;

uses(TestCase::class);

it('can render entry', function () {
    $post = Post::factory()->create(['is_published' => true])->refresh();

    livewire(InfolistPage::class, ['post' => $post])
        ->assertSchemaComponentExists('title')
        ->assertSee('badgeable-column-badge');
});

it('renders a badge only for the record it is visible on', function () {
    $draft = Post::factory()->create(['is_published' => false])->refresh();

    livewire(InfolistPage::class, ['post' => $draft])
        ->assertSee('badgeable-column-badge')
        ->assertDontSee('Published badge');

    $published = Post::factory()->create(['is_published' => true])->refresh();

    $html = livewire(InfolistPage::class, ['post' => $published])->html();

    expect(substr_count($html, 'Published badge'))->toBe(1);
});
