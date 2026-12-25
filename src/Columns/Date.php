<?php
declare(strict_types=1);

namespace Jarzon\QueryBuilder\Columns;

use Jarzon\QueryBuilder\Raw;

class Date extends ColumnBase
{
    public function date(string|null $format = null): Date
    {
        $function = 'DATE';
        $args = '';

        if($format !== null) {
            $function .= '_FORMAT';
            $args = ", '$format'";
        }

        $this->output = new Raw("$function({$this->getOutput()}$args)");

        return $this;
    }

    public function day(): Date
    {
        $this->output = new Raw("DAY({$this->getOutput()})");

        return $this;
    }

    public function month(): Date
    {
        $this->output = new Raw("MONTH({$this->getOutput()})");

        return $this;
    }

    public function year(): Date
    {
        $this->output = new Raw("YEAR({$this->getOutput()})");

        return $this;
    }

    public function min(): Date
    {
        $this->output = new Raw("MIN({$this->getOutput()})");

        return $this;
    }

    public function max(): Date
    {
        $this->output = new Raw("MAX({$this->getOutput()})");

        return $this;
    }

    public function dateAdd(string $intervalAddition): Date
    {
        $this->output = new Raw("{$this->getOutput()} + INTERVAL $intervalAddition");

        return $this;
    }

    public function dateSub(string $intervalAddition): Date
    {
        $this->output = new Raw("{$this->getOutput()} - INTERVAL $intervalAddition");

        return $this;
    }

    public function dateDiff(string|Date $column): Numeric
    {
        if($column instanceof Date) {
            $column = $column->getOutput();
        }

        $numeric = new Numeric($this->name, $this->tableAlias);

        $numeric->output = new Raw("DATEDIFF({$this->getOutput()}, $column)");

        return $numeric;
    }

    public function avg(): Date
    {
        $this->output = new Raw("AVG({$this->getOutput()})");

        return $this;
    }

    public function devide(string|int|float|Raw $value): Date
    {
        $this->output = new Raw("{$this->getOutput()} DIV $value");

        return $this;
    }
}
