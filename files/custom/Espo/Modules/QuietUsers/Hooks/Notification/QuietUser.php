<?php

namespace Espo\Modules\QuietUsers\Hooks\Notification;

use Espo\Core\Hook\Hook\BeforeSave;
use Espo\Entities\Notification;
use Espo\Entities\User;
use Espo\ORM\Entity;
use Espo\ORM\Repository\Option\SaveOptions;

/**
 * Notifications saved one by one (assignment, record removal) during a request of a quiet user.
 *
 * @implements BeforeSave<Notification>
 */
class QuietUser implements BeforeSave
{
    public function __construct(private User $user) {}

    public function beforeSave(Entity $entity, SaveOptions $options): void
    {
        if ($entity->isNew() && $this->user->get('isQuiet')) {
            $entity->set('read', true);
        }
    }
}
