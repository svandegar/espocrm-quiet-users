<?php

namespace Espo\Modules\QuietUsers\Hooks\Note;

use Espo\Core\Hook\Hook\AfterSave;
use Espo\Entities\Note;
use Espo\Entities\Notification;
use Espo\Entities\User;
use Espo\ORM\Entity;
use Espo\ORM\EntityManager;
use Espo\ORM\Repository\Option\SaveOptions;

/**
 * Stream notifications are inserted in bulk, without hooks on Notification.
 * They are marked as read here, right after the core hook (order 14) has created them.
 *
 * @implements AfterSave<Note>
 */
class QuietUser implements AfterSave
{
    public static int $order = 30;

    public function __construct(private EntityManager $entityManager) {}

    public function afterSave(Entity $entity, SaveOptions $options): void
    {
        $userId = $entity->get('createdById');

        if (!$userId || !$this->entityManager->getEntityById(User::ENTITY_TYPE, $userId)?->get('isQuiet')) {
            return;
        }

        $query = $this->entityManager
            ->getQueryBuilder()
            ->update()
            ->in(Notification::ENTITY_TYPE)
            ->set(['read' => true])
            ->where([
                'deleted' => false,
                'read' => false,
                'relatedType' => Note::ENTITY_TYPE,
                'relatedId' => $entity->getId(),
            ])
            ->build();

        $this->entityManager->getQueryExecutor()->execute($query);
    }
}
