<?php

declare(strict_types=1);

namespace Simpledynamic\Integrations;

use Simpledynamic\Base\Model\BuilderInterface;

/**
 * Билдер для транзакций
 */
interface TransactionBuilderInterface extends BuilderInterface
{
    /**
     * Выполнить действия с данными в транзакции
     */
    public function run(callable $todo): mixed;
}
