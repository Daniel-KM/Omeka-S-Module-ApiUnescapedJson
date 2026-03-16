<?php declare(strict_types=1);

namespace ApiUnescapedJson\Stdlib;

use Laminas\Json\Json;
use SplQueue;

/**
 * JSON encoder that never escapes slashes, unicode or line
 * terminators, unlike the Laminas default.
 */
class JsonUnescaped extends Json
{
    /**
     * @inheritdoc
     */
    public static function encode(
        $valueToEncode,
        $cycleCheck = false,
        array $options = []
    ) {
        if (is_object($valueToEncode)) {
            if (method_exists($valueToEncode, 'toJson')) {
                return $valueToEncode->toJson();
            }
            if (method_exists($valueToEncode, 'toArray')) {
                return static::encode(
                    $valueToEncode->toArray(),
                    $cycleCheck,
                    $options
                );
            }
        }

        $javascriptExpressions = new SplQueue();
        if (isset($options['enableJsonExprFinder'])
            && $options['enableJsonExprFinder'] == true
        ) {
            $valueToEncode = static::recursiveJsonExprFinder(
                $valueToEncode,
                $javascriptExpressions
            );
        }

        $prettyPrint = !empty($options['prettyPrint']);
        $encodedResult = self::encodeValue(
            $valueToEncode, $cycleCheck,
            $options, $prettyPrint
        );

        return self::injectJavascriptExpressions(
            $encodedResult, $javascriptExpressions
        );
    }

    /**
     * @see \Laminas\Json\Json::encodeValue()
     */
    private static function encodeValue(
        $valueToEncode,
        $cycleCheck,
        array $options,
        $prettyPrint
    ) {
        if (function_exists('json_encode')
            && static::$useBuiltinEncoderDecoder !== true
        ) {
            return self::encodeViaPhpBuiltIn(
                $valueToEncode, $prettyPrint
            );
        }
        return self::encodeViaEncoder(
            $valueToEncode, $cycleCheck,
            $options, $prettyPrint
        );
    }

    /**
     * Encode using php built-in with unescaped output.
     *
     * @see \Laminas\Json\Json::encodeViaPhpBuiltIn()
     */
    private static function encodeViaPhpBuiltIn(
        $valueToEncode,
        $prettyPrint = false
    ) {
        if (!function_exists('json_encode')
            || static::$useBuiltinEncoderDecoder === true
        ) {
            return false;
        }

        $flags = JSON_UNESCAPED_SLASHES
            | JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_LINE_TERMINATORS;
        if ($prettyPrint) {
            $flags |= JSON_PRETTY_PRINT;
        }

        return json_encode($valueToEncode, $flags);
    }

    /**
     * @see \Laminas\Json\Json::injectJavascriptExpressions()
     */
    private static function injectJavascriptExpressions(
        $encodedValue,
        SplQueue $javascriptExpressions
    ) {
        foreach ($javascriptExpressions as $expression) {
            $encodedValue = str_replace(
                sprintf('"%s"', $expression['magicKey']),
                $expression['value'],
                (string) $encodedValue
            );
        }
        return $encodedValue;
    }
}
