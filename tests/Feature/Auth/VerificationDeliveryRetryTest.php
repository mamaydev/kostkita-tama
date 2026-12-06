<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class VerificationDeliveryRetryTest extends TestCase
{
    public function test_transient_transport_failures_are_retried_until_delivery_succeeds(): void
    {
        $user = new class extends User
        {
            public int $attempts = 0;

            public function notify($instance): void
            {
                $this->attempts++;

                if ($this->attempts < 3) {
                    throw new TransportException('cURL error 6: Could not resolve host: api.resend.com');
                }
            }
        };

        $user->sendEmailVerificationNotification();

        $this->assertSame(3, $user->attempts);
    }

    public function test_delivery_gives_up_after_three_transport_failures(): void
    {
        $user = new class extends User
        {
            public int $attempts = 0;

            public function notify($instance): void
            {
                $this->attempts++;

                throw new TransportException('cURL error 6: Could not resolve host: api.resend.com');
            }
        };

        $user->sendEmailVerificationNotification();

        $this->assertSame(3, $user->attempts);
    }
}
