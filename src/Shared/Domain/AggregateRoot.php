<?php

namespace App\Shared\Domain;

use App\Shared\Domain\Event\DomainEvent;

abstract class AggregateRoot
{
    private ?DomainEvent $raisedEvent = null;

    protected function raise(DomainEvent $event): void
    {
        $this->raisedEvent = $event;
    }

    public function raisedEvent(): ?DomainEvent
    {
        return $this->raisedEvent;
    }
}
