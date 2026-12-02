<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Webhooks;

use ScalarGalaxyNode\Core\Concerns\SdkUnion;
use ScalarGalaxyNode\Core\Conversion\Contracts\Converter;
use ScalarGalaxyNode\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type NewPlanetWebhookEventShape from \ScalarGalaxyNode\Webhooks\NewPlanetWebhookEvent
 *
 * @phpstan-type UnwrapWebhookEventVariants = NewPlanetWebhookEvent
 * @phpstan-type UnwrapWebhookEventShape = UnwrapWebhookEventVariants|NewPlanetWebhookEventShape
 */
final class UnwrapWebhookEvent implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [NewPlanetWebhookEvent::class];
    }
}
