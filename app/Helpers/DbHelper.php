<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class DbHelper
{
    /**
     * Returns a SQL expression for extracting the zero-padded month (01–12)
     * from a date/datetime column, compatible with SQLite, MySQL, and PostgreSQL.
     */
    public static function monthExpr(string $col): string
    {
        return match (DB::getDriverName()) {
            'sqlite' => "strftime('%m', {$col})",
            'pgsql'  => "LPAD(EXTRACT(MONTH FROM {$col})::text, 2, '0')",
            default  => "LPAD(MONTH({$col}), 2, '0')",  // mysql / mariadb
        };
    }

    /**
     * Returns a SQL expression for extracting the 4-digit year from a column.
     */
    public static function yearExpr(string $col): string
    {
        return match (DB::getDriverName()) {
            'sqlite' => "strftime('%Y', {$col})",
            'pgsql'  => "EXTRACT(YEAR FROM {$col})",
            default  => "YEAR({$col})",
        };
    }

    /**
     * Returns a SQL expression for IFNULL / COALESCE with a scalar fallback.
     * Always uses COALESCE (works on all supported drivers).
     */
    public static function ifNull(string $col, mixed $fallback): string
    {
        $fallback = is_string($fallback) ? "'{$fallback}'" : $fallback;
        return "COALESCE({$col}, {$fallback})";
    }

    /**
     * Returns a SQL string_aggregation / GROUP_CONCAT expression.
     * Useful for comma-separated lists in reports.
     */
    public static function groupConcat(string $col, string $separator = ','): string
    {
        return match (DB::getDriverName()) {
            'pgsql'  => "STRING_AGG({$col}::text, '{$separator}')",
            default  => "GROUP_CONCAT({$col} SEPARATOR '{$separator}')",
        };
    }

    /**
     * Returns a driver-appropriate NOW() / CURRENT_TIMESTAMP expression.
     */
    public static function now(): string
    {
        return DB::getDriverName() === 'pgsql' ? 'NOW()' : 'NOW()';
    }

    /**
     * Returns a date-format expression. format uses PHP date() tokens.
     * Converts to the appropriate driver format internally.
     */
    public static function dateFormat(string $col, string $format): string
    {
        return match (DB::getDriverName()) {
            'sqlite' => "strftime('" . self::phpFormatToSqlite($format) . "', {$col})",
            'pgsql'  => "TO_CHAR({$col}, '" . self::phpFormatToPostgres($format) . "')",
            default  => "DATE_FORMAT({$col}, '" . self::phpFormatToMysql($format) . "')",
        };
    }

    private static function phpFormatToSqlite(string $format): string
    {
        return strtr($format, [
            'Y' => '%Y', 'm' => '%m', 'd' => '%d',
            'H' => '%H', 'i' => '%M', 's' => '%S',
        ]);
    }

    private static function phpFormatToPostgres(string $format): string
    {
        return strtr($format, [
            'Y' => 'YYYY', 'm' => 'MM', 'd' => 'DD',
            'H' => 'HH24', 'i' => 'MI', 's' => 'SS',
        ]);
    }

    private static function phpFormatToMysql(string $format): string
    {
        return strtr($format, [
            'Y' => '%Y', 'm' => '%m', 'd' => '%d',
            'H' => '%H', 'i' => '%i', 's' => '%s',
        ]);
    }
}
