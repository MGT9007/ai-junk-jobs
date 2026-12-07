<?php
/**
 * Dream & Junk Jobs — what this task shares with the Content service (mfsd-content), build list #24l (7.0.2).
 *
 * The task decides what is safe to share (Content service spec rule 1). Moved here from mfsd-content 1.0.0 with the
 * same rules: a job whose reason is withheld, or with any safeguarding flag (concern, urgent or moderation, released
 * or not; Mark, 6 Dec 2026), is dropped everywhere it appears; Steve's requirements are left out when any job is
 * hidden, as they may name it; the commitment is dropped when masked or flagged ('Commitment').
 *
 * Pure part (tests/test-content-section.php), no WordPress.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class AI_Junk_Jobs_Content {

    /** Item texts with any safeguarding flag in this task (any severity, any status), once each. */
    public static function flagged_items( array $flags ): array {
        $out = array();
        foreach ( $flags as $f ) {
            $t = (string) ( $f['item_text'] ?? '' );
            if ( $t !== '' ) $out[ $t ] = true;
        }
        return array_keys( $out );
    }

    /** The section from mfsd_get_dream_junk_jobs() data; null when there is nothing to share. */
    public static function clean( ?array $d, string $withheld_text, array $flagged = array() ): ?array {
        if ( ! $d ) return null;
        $hidden = array();
        foreach ( $flagged as $f ) $hidden[ (string) $f ] = true;
        foreach ( array( 'dream_reasons', 'junk_reasons' ) as $k ) {
            foreach ( (array) ( $d[ $k ] ?? array() ) as $job => $why ) if ( (string) $why === $withheld_text ) $hidden[ (string) $job ] = true;
        }
        $keep_list = fn( $list ) => array_values( array_filter( array_map( 'strval', (array) $list ), fn( $j ) => $j !== '' && ! isset( $hidden[ $j ] ) ) );
        $keep_map  = function ( $map ) use ( $hidden ) {
            $o = array();
            foreach ( (array) $map as $job => $v ) if ( ! isset( $hidden[ (string) $job ] ) ) $o[ (string) $job ] = $v;
            return $o;
        };
        return array(
            'dream_ranked' => $keep_list( $d['dream_ranked'] ?? array() ), 'dream_reasons' => $keep_map( $d['dream_reasons'] ?? array() ),
            'fit' => $keep_map( $d['fit'] ?? array() ), 'twists' => $keep_list( $d['twists'] ?? array() ),
            'requirements' => $hidden ? array() : array_values( (array) ( $d['requirements'] ?? array() ) ), // Steve's lines may name a hidden job
            'junk_ranked' => $keep_list( $d['junk_ranked'] ?? array() ), 'junk_reasons' => $keep_map( $d['junk_reasons'] ?? array() ),
            'chosen_action' => isset( $d['chosen_action'] ) && $d['chosen_action'] !== '' ? (string) $d['chosen_action'] : null,
            'commitment_text' => isset( $d['commitment_text'] ) && $d['commitment_text'] !== '' && $d['commitment_text'] !== $withheld_text && ! isset( $hidden['Commitment'] ) ? (string) $d['commitment_text'] : null,
        );
    }
}
