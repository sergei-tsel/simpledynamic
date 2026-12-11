<?php

declare(strict_types=1);

namespace Simpledynamic\Services\Arrays;

use Simpledynamic\Integrations\TransactionBuilderInterface;

/**
 * Билдер для транзакций данных, записанных в виде ключей и значений
 */
final class KeyValueTransactionBuilder implements TransactionBuilderInterface
{
    public function __construct(
        private SnapshotableBuilderInterface $builder,
    ) {}

    /**
     * Выполнить действия с данными, записанными в виде ключей и значений, в транзакции
     */
    /**
     * @throws \Throwable
     */
    #[\Override]
    public function run(callable $todo): mixed
    {
        $snapshot = $this->builder->snapshot();

        try {
            return $todo();
        } catch (\Throwable $exception) {
            $this->builder->restore($snapshot);

            throw $exception;
        }
    }
}
