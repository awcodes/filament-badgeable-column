<?php

declare(strict_types=1);

use Awcodes\BadgeableColumn\Tests\Fixtures\Livewire\PostsTable;
use Awcodes\BadgeableColumn\Tests\TestCase;
use Workbench\App\Models\Post;

use function Pest\Livewire\livewire;

uses(TestCase::class);

it('can render column', function () {
    Post::factory()->create(['is_published' => true]);

    livewire(PostsTable::class)
        ->assertCanRenderTableColumn('title')
        ->assertSee('badgeable-column-badge');
});

it('keeps badge groups from shrinking below their content width', function () {
    Post::factory()->create(['is_published' => true]);

    // Filament's badges truncate their labels, so without a minimum width a squeezed table clips them.
    livewire(PostsTable::class)
        ->assertSeeHtml('margin-inline-end:0.25rem;min-width:max-content;')
        ->assertSeeHtml('margin-inline-start:0.25rem;min-width:max-content;');
});

it('renders the column prefix and suffix alongside badges', function () {
    $post = Post::factory()->create(['is_published' => true]);

    livewire(PostsTable::class)
        ->assertSee('Post:')
        ->assertSee('(' . mb_strlen($post->title) . ' chars)')
        ->assertSee('badgeable-column-badge');
});

it('renders a badge only for the records it is visible on', function () {
    Post::factory()->create(['is_published' => false]);

    livewire(PostsTable::class)
        ->assertSee('badgeable-column-badge')
        ->assertDontSee('Published badge');

    Post::factory()->create(['is_published' => true]);

    $html = livewire(PostsTable::class)->html();

    expect(substr_count($html, 'Published badge'))->toBe(1);
});
