<?php

/**
 * This file is only to be used for "PHPstan".
 * For its autoloading, kindly see "Version".
 */

// @codeCoverageIgnoreStart
use Zapheus\Bridge\Psr\Version;

$number = Version::isVersion2() ? '\V2' : '\V1';

// Aliases for the PSR-11 implementation ---
$ns = 'Zapheus\Bridge\Psr';

$orig = $ns . $number . '\Container';
class_alias($orig, $ns . '\PsrContainer');
// -----------------------------------------

// Aliases for the Interop implementation ---
$in = 'Zapheus\Bridge\Psr\Interop';

$orig = $in . $number . '\Container';
class_alias($orig, $in . '\PsrContainer');
// ------------------------------------------
// @codeCoverageIgnoreEnd
