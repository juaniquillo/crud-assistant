<?php

declare(strict_types=1);

namespace Juaniquillo\CrudAssistant;

use Juaniquillo\CrudAssistant\Contracts\InputCollectionInterface;
use Juaniquillo\CrudAssistant\Contracts\InputInterface;

/**
 * Crud Assistant Manager.
 */
final readonly class CrudAssistant
{
    private InputCollectionInterface $collection;

    /** @param array<int|string, InputInterface> $inputs */
    public function __construct(array $inputs = [], ?string $name = null, ?string $label = null, ?InputCollectionInterface $collection = null)
    {
        $this->collection = $collection ?? new InputCollection($name, $label);
        $this->collection->setInputs($inputs);
    }

    /** @param array<int|string, InputInterface> $inputs */
    public static function make(array $inputs = [], ?string $name = null, ?string $label = null, ?InputCollectionInterface $collection = null): InputCollectionInterface
    {
        return new self($inputs, $name, $label, $collection)->getCollection();
    }

    public function getCollection(): InputCollectionInterface
    {
        return $this->collection;
    }
}
