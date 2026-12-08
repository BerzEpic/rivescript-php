<?php
/** Isolated Axiom RiveScript helpers for WordPress (MIT license). */
namespace Axiom\Rivescript\Support;
use Axiom\Rivescript\Cortex\Synapse;
final class Runtime {
  public static function synapse(): Synapse { return Synapse::getInstance(); }
  public static function startsWith(string $haystack, string $needle): bool { return Str::startsWith($haystack, $needle); }
  public static function endsWith(string $haystack, string $needle): bool { return Str::endsWith($haystack, $needle); }
  public static function removeWhitespace(string $value): string { return Str::removeWhitespace($value); }
  // Upstream wrote Monolog files inside the plugin. Maxbot routes parser diagnostics
  // through WhatsappLogger so the diagnostics, production and debug opt-ins apply.
  // Returns true only when the entry was recorded; logging never breaks parsing.
  private const LOGGER = '\\Maxbot\\Addons\\Whatsapp\\Logger\\WhatsappLogger';
  public static function warning(string $message, array $context = []): bool {
    $logger = self::LOGGER;
    if (!class_exists($logger) || !method_exists($logger, 'is_enabled') || !$logger::is_enabled()) { return false; }
    $logger::warning($message, $context, $logger::TYPE_PARSER);
    return true;
  }
  public static function debug(string $message, array $context = []): bool {
    $logger = self::LOGGER;
    if (!class_exists($logger) || !method_exists($logger, 'is_debug_enabled') || !$logger::is_debug_enabled()) { return false; }
    $logger::log($logger::TYPE_PARSER, 'debug', $message, $context);
    return true;
  }
  public static function logWarning(string $message, array $context = []): bool { return self::warning($message, $context); }
  public static function logDebug(string $message, array $context = []): bool { return self::debug($message, $context); }
}
