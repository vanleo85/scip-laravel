<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Config;

enum RuntimeMode: string
{
    case Safe = 'safe';
    case Full = 'full';
}
