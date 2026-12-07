<?php

declare(strict_types=1);

namespace App\shared\http;

/**
 * Consumer-side port: the id of the authenticated customer, or null for a guest.
 */
interface Authenticator
{
    public function customerId(): ?string;
}
