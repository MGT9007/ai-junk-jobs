# Dream & Junk Jobs 7.0.2: changes (build list 24l, 7 Dec 2026)

**Change spec:** `handovers/specs-2026-10-23/CONTENT_SERVICE_24L_CHANGES_v1_0_0.md`.

- **Requires MFSD Content** (`Requires Plugins: mfsd-content`).
- **Registers its section** `dream_junk_jobs` with the Content service on `plugins_loaded`. The cleaning moved here from `mfsd-content` 1.0.0 with the same rules, in new `includes/class-junk-jobs-content.php` (`AI_Junk_Jobs_Content`):
  - a withheld or flagged job (any flag, any severity, released or not) is dropped everywhere
  - requirements are left out when any job is hidden
  - a masked or flagged commitment is dropped
- **Student facts from the Content service:**
  - the first name (`display_name()`), the age (minimum words, the careers chat, the parent summary) and the age wording all come from Context
  - the Who Am I character for prompts now comes from `mfsd_content_result( $user_id, 'who_am_i' )`
  - the results screen's avatar still uses the Personality Test's own getter; whether the screen shows the character or the unlock card now uses the same source as the prompts, so they always agree (review, 7 Dec)
- **`mbti_type` no longer stored:** the column is kept; nothing reads it (#12f, no personality code anywhere).
- **Not changed:** the shared `mfsd-shared-helpers.php` and `class-mfsd-parent-tabs.php` (identical copies across the plugins; one platform-wide change later); parent names.
- **Admin warning (review):** an error notice for admins while MFSD Content 1.1.0+ isn't active. It's a warning only, with no fallback code.
- **Tests (new runner):** `php tests/run.php`, 8 tests.
