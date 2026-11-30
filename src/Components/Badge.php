<?php

declare(strict_types=1);

namespace Awcodes\BadgeableColumn\Components;

use Closure;
use Filament\Infolists\Components\Entry;
use Filament\Support\Components\ViewComponent;
use Filament\Support\Concerns\HasColor;
use Filament\Support\Concerns\HasFontFamily;
use Filament\Support\Concerns\HasWeight;
use Filament\Support\Enums\Size;
use Filament\Tables\Columns\Column;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;

/**
 * A badge is rendered by a column or an entry, but it is neither. It owns its
 * name, label and visibility instead of borrowing Filament's table column
 * concerns, which are free to rely on methods only a column has.
 */
class Badge extends ViewComponent
{
    use HasColor;
    use HasFontFamily;
    use HasWeight;

    protected string $view = 'badgeable-column::components.badge';

    protected Column | Entry $column;

    protected string $name;

    protected string | Htmlable | Closure | null $label = null;

    protected bool $shouldTranslateLabel = false;

    protected bool | Closure $isHidden = false;

    protected bool | Closure $isVisible = true;

    protected bool | Closure | null $shouldBePill = true;

    protected Size | string | Closure | null $size = null;

    final public function __construct(string $name)
    {
        $this->name($name);
    }

    public static function make(string $name): static
    {
        $static = app(static::class, ['name' => $name]);
        $static->configure();

        return $static;
    }

    public function name(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function label(string | Htmlable | Closure | null $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function translateLabel(bool $shouldTranslateLabel = true): static
    {
        $this->shouldTranslateLabel = $shouldTranslateLabel;

        return $this;
    }

    public function hidden(bool | Closure $condition = true): static
    {
        $this->isHidden = $condition;

        return $this;
    }

    public function visible(bool | Closure $condition = true): static
    {
        $this->isVisible = $condition;

        return $this;
    }

    public function isPill(bool | Closure | null $condition): static
    {
        $this->shouldBePill = $condition;

        return $this;
    }

    public function size(Size | string | Closure | null $size): static
    {
        $this->size = $size;

        return $this;
    }

    public function column(Column | Entry $column): static
    {
        $this->column = $column;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getLabel(): string | Htmlable
    {
        $label = $this->evaluate($this->label) ?? (string) str($this->getName())
            ->beforeLast('.')
            ->afterLast('.')
            ->kebab()
            ->replace(['-', '_'], ' ')
            ->ucfirst();

        return $this->shouldTranslateLabel ? __($label) : $label;
    }

    public function getSize(): Size | string | null
    {
        $size = $this->evaluate($this->size);

        if (! is_string($size)) {
            return $size;
        }

        return Size::tryFrom($size) ?? $size;
    }

    /**
     * @return Model | array<string, mixed> | null
     */
    public function getRecord(): Model | array | null
    {
        return $this->column->getRecord();
    }

    public function isHidden(): bool
    {
        if ($this->evaluate($this->isHidden)) {
            return true;
        }

        return ! $this->evaluate($this->isVisible);
    }

    public function isVisible(): bool
    {
        return ! $this->isHidden();
    }

    public function shouldBePill(): bool
    {
        return (bool) $this->evaluate($this->shouldBePill);
    }

    protected function resolveDefaultClosureDependencyForEvaluationByName(string $parameterName): array
    {
        return match ($parameterName) {
            'record' => [$this->getRecord()],
            'state' => [$this->getLabel()],
            default => parent::resolveDefaultClosureDependencyForEvaluationByName($parameterName),
        };
    }
}
