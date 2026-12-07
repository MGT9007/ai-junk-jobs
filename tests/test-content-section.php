<?php
/* 24l: Dream & Junk Jobs owns what it shares with the Content service (moved from mfsd-content 1.0.0, same rules). */
$J = 'AI_Junk_Jobs_Content';

t( 'section: a job whose reason is withheld is dropped everywhere; masked commitment dropped', function () use ( $J ) {
    $d = array( 'status' => 'completed', 'dream_ranked' => array( 'Vet', 'BadJob', 'Pilot' ), 'dream_reasons' => array( 'Vet' => 'Animals', 'BadJob' => '(not shown)', 'Pilot' => 'Travel' ),
        'fit' => array( 'Vet' => 'great', 'BadJob' => 'x' ), 'twists' => array( 'BadJob', 'Pilot' ), 'requirements' => array( 'Science' ),
        'junk_ranked' => array( 'Cleaner', 'Rude' ), 'junk_reasons' => array( 'Cleaner' => 'Boring', 'Rude' => '(not shown)' ),
        'actions' => null, 'chosen_action' => 'Visit a vet', 'commitment_text' => '(not shown)' );
    $c = $J::clean( $d, '(not shown)' );
    eq( $c['dream_ranked'], array( 'Vet', 'Pilot' ) ); eq( $c['dream_reasons'], array( 'Vet' => 'Animals', 'Pilot' => 'Travel' ) );
    eq( $c['fit'], array( 'Vet' => 'great' ) ); eq( $c['twists'], array( 'Pilot' ) ); eq( $c['junk_ranked'], array( 'Cleaner' ) );
    eq( $c['junk_reasons'], array( 'Cleaner' => 'Boring' ) ); eq( $c['commitment_text'], null ); eq( $c['chosen_action'], 'Visit a vet' );
    eq( array_key_exists( 'status', $c ), false );
} );
t( 'section: requirements are left out when any job is hidden (Steve\'s text may name it)', function () use ( $J ) {
    $d = array( 'dream_ranked' => array( 'Vet' ), 'dream_reasons' => array( 'Vet' => 'Animals' ), 'fit' => array(), 'twists' => array(),
        'requirements' => array( 'Being a vet needs science' ), 'junk_ranked' => array( 'Hidden' ), 'junk_reasons' => array( 'Hidden' => '(not shown)' ),
        'chosen_action' => null, 'commitment_text' => null );
    eq( $J::clean( $d, '(not shown)' )['requirements'], array() );
    $d['junk_ranked'] = array( 'Cleaner' ); $d['junk_reasons'] = array( 'Cleaner' => 'Boring' );
    eq( $J::clean( $d, '(not shown)' )['requirements'], array( 'Being a vet needs science' ) );
} );
t( 'section: any flagged job (concern, urgent, moderation) is dropped; a flagged commitment too', function () use ( $J ) {
    $d = array( 'dream_ranked' => array( 'Vet', 'Flagged job' ), 'dream_reasons' => array( 'Vet' => 'Animals', 'Flagged job' => 'concern-level words' ),
        'fit' => array(), 'twists' => array(), 'requirements' => array(), 'junk_ranked' => array(), 'junk_reasons' => array(), 'chosen_action' => null, 'commitment_text' => 'Ask a vet' );
    $c = $J::clean( $d, '(not shown)', array( 'Flagged job', 'Commitment' ) );
    eq( $c['dream_ranked'], array( 'Vet' ) ); eq( array_keys( $c['dream_reasons'] ), array( 'Vet' ) ); eq( $c['commitment_text'], null );
} );
t( 'section: nothing to share is null', function () use ( $J ) {
    eq( $J::clean( null, '(not shown)' ), null );
} );
t( 'flagged items: every flag\'s item text, any severity or status, once each', function () use ( $J ) {
    $flags = array( array( 'item_text' => 'Flagged job', 'severity' => 'concern' ), array( 'item_text' => 'Commitment', 'severity' => 'moderation', 'released_at' => '2026-12-01' ),
        array( 'item_text' => 'Flagged job', 'severity' => 'urgent' ), array( 'item_text' => '', 'severity' => 'concern' ), array( 'severity' => 'concern' ) );
    eq( $J::flagged_items( $flags ), array( 'Flagged job', 'Commitment' ) );
} );

/* 24l: student facts come from the Content service, not copies in this plugin. */
t( 'student facts: the plugin no longer reads age, first name or Who Am I for its prompts itself', function () {
    $src = file_get_contents( dirname( __DIR__ ) . '/ai-junk-jobs.php' );
    eq( substr_count( $src, 'mfsd_get_student_age(' ), 0, 'mfsd_get_student_age calls' );
    eq( preg_match( '/Requires Plugins:\s*mfsd-content/', $src ), 1, 'Requires Plugins header' );
    eq( substr_count( $src, "mfsd_content_register( 'dream_junk_jobs'" ), 1, 'registers its section' );
    eq( substr_count( $src, "mfsd_content_result( \$user_id, 'who_am_i' )" ), 1, 'Who Am I for prompts from Context' );
} );
t( 'review 24l, should 1: the screen\'s "has Who Am I" check uses the same source as the prompts', function () {
    $src = file_get_contents( dirname( __DIR__ ) . '/ai-junk-jobs.php' );
    eq( preg_match( "/function personality_state\(.*?\n    \}/s", $src, $m ), 1 );
    eq( strpos( $m[0], '$this->prompt_profile( $user_id )' ) !== false, true, 'personality_state uses prompt_profile' );
    eq( strpos( $m[0], '$this->profile( $user_id )' ), false, 'not the Personality Test getter directly' );
} );
t( 'review 24l, should 2: admins are warned when MFSD Content 1.1.0+ is not active (a warning, not fallback code)', function () {
    $src = file_get_contents( dirname( __DIR__ ) . '/ai-junk-jobs.php' );
    eq( preg_match( "/add_action\( 'admin_notices'.*?function_exists\( 'mfsd_content_result' \).*?MFSD Content 1\.1\.0/s", $src ), 1 );
} );
