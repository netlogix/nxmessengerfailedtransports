<?php

declare(strict_types=1);

namespace Netlogix\Nxmessengerfailedtransports\Messenger\EventListener;

use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ServiceLocator;
use Symfony\Component\Messenger\Event\WorkerMessageFailedEvent;
use Symfony\Component\Messenger\Stamp\DelayStamp;
use Symfony\Component\Messenger\Stamp\RedeliveryStamp;
use Symfony\Component\Messenger\Stamp\SentToFailureTransportStamp;
use TYPO3\CMS\Core\Attribute\AsEventListener;

/**
 * Based on TransportLocator from Symfony Messenger Integration (https://forge.typo3.org/issues/97700)
 * and \Symfony\Component\Messenger\EventListener\SendFailedMessageToFailureTransportListener.
 */
#[AsEventListener(identifier: 'nxmessengerfailedtransports.send_failed_message_to_failure_transport_listener', event: WorkerMessageFailedEvent::class)]
final readonly class SendFailedMessageToFailureTransportListener
{
    public function __construct(
        private ServiceLocator $failureSenders,
        private ?LoggerInterface $logger = null
    ) {
    }

    public function __invoke(WorkerMessageFailedEvent $event): void
    {
        if ($event->willRetry()) {
            return;
        }

        if (!$this->failureSenders->has($event->getReceiverName())) {
            return;
        }

        /* @var SenderInterface $failureSender */
        $failureSender = $this->failureSenders->get($event->getReceiverName());

        $envelope = $event->getEnvelope();

        $envelope = $envelope->with(
            new SentToFailureTransportStamp($event->getReceiverName()),
            new DelayStamp(0),
            new RedeliveryStamp(0)
        );

        $this->logger?->info('Rejected message {class} will be sent to the failure transport {transport}.', [
            'class' => $envelope->getMessage()::class,
            'transport' => $failureSender::class,
        ]);

        $failureSender->send($envelope);
    }
}
