<?php

declare(strict_types=1);

use Awcodes\BadgeableColumn\Components\Badge;

arch('a badge does not borrow table column concerns')
    ->expect(Badge::class)
    ->not->toUse('Filament\Tables\Columns\Concerns');
