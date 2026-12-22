<?php
/** Isolated Axiom RiveScript helpers for WordPress (MIT license). */
namespace Axiom\Rivescript\Support;
use Axiom\Rivescript\Cortex\Synapse;
final class Runtime {
  public static function synapse(): Synapse { return Synapse::getInstance(); }
  public static function startsWith(string $haystack, string $needle): bool { return Str::startsWith($haystack, $needle); }
  public static function endsWith(string $haystack, string $needle): bool { return Str::endsWith($haystack, $needle); }
  public static function removeWhitespace(string $value): string { return Str::removeWhitespace($value); }
  // Upstream wrote Monolog files inside the plugin. Maxbot hands parser diagnostics to
  // the running channel's flow log: FlowRunner::engine() sets the sink for the request.
  // Returns true only when a sink took the entry; logging never breaks parsing.
  /** @var callable|null function( string $level, string $message, array $context ): void */
  private static $sink = null;
  public static function setLogSink(?callable $sink): void { self::$sink = $sink; }
  public static function warning(string $message, array $context = []): bool { return self::emit('info', $message, $context); }
  public static function debug(string $message, array $context = []): bool { return self::emit('debug', $message, $context); }
  private static function emit(string $level, string $message, array $context): bool {
    if (null === self::$sink) { return false; }
    try { call_user_func(self::$sink, $level, $message, $context); } catch (\Throwable $error) { return false; }
    return true;
  }
  public static function logWarning(string $message, array $context = []): bool { return self::warning($message, $context); }
  public static function logDebug(string $message, array $context = []): bool { return self::debug($message, $context); }
}
