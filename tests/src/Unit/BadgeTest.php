<?php

declare(strict_types=1);

use Awcodes\BadgeableColumn\Components\Badge;
use Awcodes\BadgeableColumn\Components\BadgeableColumn;
use Awcodes\BadgeableColumn\Tests\TestCase;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\Size;
use Illuminate\Support\HtmlString;
use Workbench\App\Models\Post;

uses(TestCase::class);

beforeEach(function () {
    $this->component = (new Badge('test'));
});

it('has correct color', function (string | array | Closure $color) {
    $this->component->color($color);

    expect($this->component)
        ->getColor()->toBe($color);
})->with([
    Color::Pink['500'],
    '#badA55',
    'danger',
    fn () => Color::Slate['500'],
]);

it('has correct size', function (string | Closure | Size $size) {
    $this->component->size($size);

    expect($this->component)
        ->getSize()->toBeInstanceOf(Size::class);

    if ($size instanceof Size) {
        expect($this->component->getSize())->toBe($size);
    } else {
        expect($this->component->getSize()->value)->toBe($size);
    }
})->with([
    'md',
    fn () => 'lg',
    Size::ExtraLarge,
]);

it('has correct font family', function (string | Closure | FontFamily $family) {
    $this->component->fontFamily($family);

    expect($this->component)
        ->getFontFamily()->toBeInstanceOf(FontFamily::class);

    if ($family instanceof FontFamily) {
        expect($this->component->getFontFamily())->toBe($family);
    } else {
        expect($this->component->getFontFamily()->value)->toBe($family);
    }
})->with([
    'serif',
    fn () => 'sans',
    FontFamily::Mono,
]);

it('has correct font weight', function (string | Closure | FontWeight $family) {
    $this->component->weight($family);

    expect($this->component)
        ->getWeight()->toBeInstanceOf(FontWeight::class);

    if ($family instanceof FontWeight) {
        expect($this->component->getWeight())->toBe($family);
    } else {
        expect($this->component->getWeight()->value)->toBe($family);
    }
})->with([
    'bold',
    fn () => 'medium',
    FontWeight::Black,
]);

it('has a name', function () {
    expect($this->component)
        ->getName()->toBe('test');

    $this->component->name('renamed');

    expect($this->component)
        ->getName()->toBe('renamed');
});

it('uses its name as the default label', function (string $name, string $label) {
    expect(Badge::make($name))
        ->getLabel()->toBe($label);
})->with([
    ['status', 'Status'],
    ['is_published', 'Is published'],
    ['featured-post', 'Featured post'],
    ['isFeatured', 'Is featured'],
    ['author.first_name', 'Author'],
]);

it('has correct label', function (string | HtmlString | Closure $label) {
    $this->component->label($label);

    expect((string) $this->component->getLabel())->toBe('Custom label');
})->with([
    'Custom label',
    fn () => 'Custom label',
    new HtmlString('Custom label'),
]);

it('falls back to its name when the label is null', function () {
    $this->component->label(null);

    expect($this->component)
        ->getLabel()->toBe('Test');
});

it('can translate its label', function () {
    app('translator')->addLines(['badges.published' => 'Publié'], app()->getLocale());

    $this->component->label('badges.published');

    expect($this->component)
        ->getLabel()->toBe('badges.published');

    $this->component->translateLabel();

    expect($this->component)
        ->getLabel()->toBe('Publié');
});

it('is visible by default', function () {
    expect($this->component)
        ->isHidden()->toBeFalse()
        ->isVisible()->toBeTrue();
});

it('can be hidden', function (bool | Closure $condition) {
    $this->component->hidden($condition);

    expect($this->component)
        ->isHidden()->toBeTrue()
        ->isVisible()->toBeFalse();
})->with([
    true,
    fn () => true,
]);

it('can be made not visible', function (bool | Closure $condition) {
    $this->component->visible($condition);

    expect($this->component)
        ->isHidden()->toBeTrue()
        ->isVisible()->toBeFalse();
})->with([
    false,
    fn () => false,
]);

it('can be explicitly shown', function (bool | Closure $condition) {
    $this->component->visible($condition);

    expect($this->component)
        ->isHidden()->toBeFalse()
        ->isVisible()->toBeTrue();
})->with([
    true,
    fn () => true,
]);

it('can be explicitly not hidden', function (bool | Closure $condition) {
    $this->component->hidden($condition);

    expect($this->component)
        ->isHidden()->toBeFalse()
        ->isVisible()->toBeTrue();
})->with([
    false,
    fn () => false,
]);

it('is hidden and visible without an argument', function () {
    expect(Badge::make('test')->hidden())
        ->isHidden()->toBeTrue();

    expect(Badge::make('test')->visible())
        ->isVisible()->toBeTrue();
});

it('stays hidden when it is both hidden and visible', function () {
    $this->component
        ->hidden()
        ->visible();

    expect($this->component)
        ->isHidden()->toBeTrue()
        ->isVisible()->toBeFalse();
});

it('reads its record from the column it belongs to', function () {
    $post = Post::factory()->create(['is_published' => true]);

    $this->component->column(BadgeableColumn::make('title')->record($post));

    expect($this->component->getRecord())->toBe($post);
});

it('passes the record to label and visibility closures', function () {
    $post = Post::factory()->create(['title' => 'Hello', 'is_published' => false]);

    $this->component
        ->column(BadgeableColumn::make('title')->record($post))
        ->label(fn (Post $record): string => $record->title)
        ->visible(fn (Post $record): bool => $record->is_published);

    expect($this->component)
        ->getLabel()->toBe('Hello')
        ->isHidden()->toBeTrue();
});

it('supports array records', function () {
    $record = ['status' => 'Draft', 'is_published' => false];

    $this->component
        ->column(BadgeableColumn::make('title')->record($record))
        ->label(fn (array $record): string => $record['status'])
        ->hidden(fn (array $record): bool => $record['is_published']);

    expect($this->component)
        ->getRecord()->toBe($record)
        ->getLabel()->toBe('Draft')
        ->isHidden()->toBeFalse();
});
