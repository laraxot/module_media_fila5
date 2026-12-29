<?php

declare(strict_types=1);

namespace Modules\Media\Models\Relations;

use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Database\Grammar;
use Illuminate\Database\Query\Grammars\MySqlGrammar;

/** Una colonna letta come testo, per confrontarla con una colonna stringa su ogni database. */
final readonly class ColumnAsText implements Expression
{
    public function __construct(private string $column)
    {
        // ...
    }

    public function getValue(Grammar $grammar): string
    {
        // MySQL e MariaDB accettano solo `char` nel cast.
        return sprintf('cast(%s as %s)', $grammar->wrap($this->column), $grammar instanceof MySqlGrammar ? 'char' : 'varchar');
    }
}
