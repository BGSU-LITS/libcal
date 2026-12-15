<?php

declare(strict_types=1);

namespace Lits\LibCal\Data\Space\Reserve;

use Lits\LibCal\Data;
use Lits\LibCal\Data\TraitQuestions;
use Lits\LibCal\Exception\DataException;

final class PayloadReserveSpaceData extends Data
{
    use TraitQuestions;

    /** @required */
    public \DateTime $start;

    /** @required */
    public string $fname;

    /** @required */
    public string $lname;

    /** @required */
    public string $email;

    /**
     * @var BookingReserveSpaceData[] $bookings
     * @required
     */
    public array $bookings;

    public ?string $nickname = null;
    public ?float $cost = null;
    public ?bool $adminbooking = null;
    public ?bool $test = null;

    /**
     * Get properties as a JSON object.
     *
     * @return string JSON object with unused properties removed, date/times
     *  specified as strings in the correct format, questions added as
     *  properties and unexpected arrays formatted as comma separated strings.
     * @throws DataException
     */
    #[\Override]
    public function json(): string
    {
        $format = 'Y-m-d\TH:i:sO';

        // @phpstan-ignore arrayFilter.strict
        $data = \array_filter((array) $this);
        $data['start'] = $this->start->format($format);
        $data['bookings'] = [];

        foreach ($this->bookings as $item => $booking) {
            // @phpstan-ignore arrayFilter.strict
            $data['bookings'][$item] = \array_filter((array) $booking);
            $data['bookings'][$item]['to'] = $booking->to->format($format);
        }

        unset($data['questions']);

        foreach ($this->questions as $key => $value) {
            $data[$key] = $value;
        }

        foreach (\array_keys($data) as $key) {
            if ($key === 'bookings' || !\is_array($data[$key])) {
                continue;
            }

            /** @var string[] */
            $strings = $data[$key];
            $data[$key] = \implode(', ', $strings);
        }

        try {
            return \json_encode($data, \JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new DataException(
                'JSON could not be encoded',
                0,
                $exception
            );
        }
    }
}
