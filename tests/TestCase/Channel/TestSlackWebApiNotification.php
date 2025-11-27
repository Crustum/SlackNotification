<?php
declare(strict_types=1);

namespace Crustum\SlackNotification\Test\TestCase\Channel;

use Cake\Datasource\EntityInterface;
use Crustum\Notification\AnonymousNotifiable;
use Crustum\Notification\Notification;

/**
 * Test Slack Web API Notification
 */
class TestSlackWebApiNotification extends Notification
{
    /**
     * @inheritDoc
     */
    public function via(EntityInterface|AnonymousNotifiable $notifiable): array
    {
        return ['slack'];
    }

    /**
     * Get Slack message
     *
     * @param \Cake\Datasource\EntityInterface|\Crustum\Notification\AnonymousNotifiable $notifiable Notifiable entity
     * @return mixed
     */
    public function toSlack(EntityInterface|AnonymousNotifiable $notifiable): mixed
    {
        return null;
    }
}
