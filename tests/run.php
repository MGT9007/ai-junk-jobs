<?php
/**
 * Plain-PHP test runner for Dream & Junk Jobs' pure code (no WordPress). Run: php tests/run.php
 */
if ( ! defined( 'ABSPATH' ) ) define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['__djj_tests'] = array();
function t( string $name, callable $fn ): void { $GLOBALS['__djj_tests'][] = array( $name, $fn ); }
function eq( $a, $b, string $msg = '' ): void {
    if ( $a !== $b ) throw new Exception( ( $msg ? "$msg: " : '' ) . 'expected ' . var_export( $b, true ) . ', got ' . var_export( $a, true ) );
}

$f = dirname( __DIR__ ) . '/includes/class-junk-jobs-content.php';
if ( file_exists( $f ) ) require_once $f;
foreach ( glob( __DIR__ . '/test-*.php' ) as $tf ) require $tf;

$fail = 0;
foreach ( $GLOBALS['__djj_tests'] as [ $name, $fn ] ) {
    try { $fn(); echo "PASS $name\n"; }
    catch ( Throwable $e ) { $fail++; echo "FAIL $name — " . $e->getMessage() . "\n"; }
}
echo ( $fail ? "$fail failed" : 'all passed' ) . ' (' . count( $GLOBALS['__djj_tests'] ) . " tests)\n";
exit( $fail ? 1 : 0 );
