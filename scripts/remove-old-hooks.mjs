/**
 * `composer run setup` runs this: switches off the git hooks an older clone still
 * has configured. Never fails the install.
 */

import { disarmOldHooks } from './lib/git.mjs'

if (disarmOldHooks()) {
  console.log('\x1b[1;32m✓\x1b[0m old git hooks switched off (core.hooksPath removed)')
}
