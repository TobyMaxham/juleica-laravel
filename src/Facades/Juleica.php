<?php

declare(strict_types=1);

namespace JuleicaPhp\Laravel\Facades;

use DateTimeInterface;
use Illuminate\Support\Facades\Facade;
use JuleicaPhp\Juleica\DTO\JuleicaCardStatus;

/**
 * @method static JuleicaCardStatus checkCard(string $cardNumber, ?DateTimeInterface $validTill = null, ?DateTimeInterface $birthday = null, ?string $firstname = null, ?string $lastname = null, ?DateTimeInterface $validAt = null, bool $checkExtension = false)
 *
 * @see \JuleicaPhp\Juleica\JuleicaClient
 */
final class Juleica extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'juleica';
    }
}
