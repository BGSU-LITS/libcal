<?php

declare(strict_types=1);

namespace Lits\LibCal\Data\Hours;

use Lits\LibCal\Data;

/** @api */
class OpeningHoursData extends Data
{
    public ?string $from = null;
    public ?string $to = null;
}
