<?php

namespace MauticPlugin\CustomObjectsBundle\DataPersister;

use ApiPlatform\Metadata\DeleteOperationInterface;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use MauticPlugin\CustomObjectsBundle\Entity\CustomItem;
use MauticPlugin\CustomObjectsBundle\Model\CustomItemModel;

/**
 * @implements ProcessorInterface<CustomItem, CustomItem|void>
 */
final class CustomItemDataPersister implements ProcessorInterface
{
    public function __construct(private CustomItemModel $customItemModel)
    {
    }

    /**
     * @param mixed[] $uriVariables
     * @param mixed[] $context
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        if (!$data instanceof CustomItem) {
            return $data;
        }

        if ($operation instanceof DeleteOperationInterface) {
            $this->customItemModel->delete($data);

            return null;
        }

        $this->customItemModel->save($data);

        return $data;
    }
}
