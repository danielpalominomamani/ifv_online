<?php
namespace App\Logging;

use App\Models\ErrorLog;
use Monolog\Handler\AbstractProcessingHandler;
use Monolog\LogRecord;

class DatabaseLoggerHandler extends AbstractProcessingHandler
{
    protected function write(LogRecord $record): void
    {
        $context = $record->context;
        $exception = $context['exception'] ?? null;

        ErrorLog::create([
            'id_usuario'  => session('usuario')->id_usuario ?? null,
            'level'       => $record->level->getName(),
            'message'     => $record->message,
            'stack_trace' => $exception ? $exception->getTraceAsString() : null,
            'file'        => $exception ? $exception->getFile() : null,
            'line'        => $exception ? $exception->getLine() : ($context['line'] ?? null),
            'context'     => json_encode($context)
        ]);
    }
}
