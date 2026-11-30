/**
 * `composer build` — build the shippable assets, offline.
 *
 * The artisan caches are written to PROVE they can be written offline, and
 * because view:cache compiles every Blade file and is the only syntax check they
 * get. They must NEVER survive this script, so the clear runs from `finally`
 * rather than as a later step.
 *
 * Without that, a failing `npm run build` — or one Ctrl-C — leaves
 * bootstrap/cache/config.php on disk, baked with the placeholders below. Laravel
 * then stops reading .env entirely: APP_ENV=production, APP_DEBUG=false and the
 * all-zero placeholder APP_KEY become the running configuration, Herd serves
 * production with a publicly known key, and neither `git status` nor
 * `composer site:status` shows anything, because bootstrap/cache is gitignored.
 *
 * Placeholders so the build runs with no infrastructure and no real application
 * key. A real value already in the environment wins.
 */

import { execFileSync } from 'node:child_process'
import { php } from './lib/site.mjs'

const isWindows = process.platform === 'win32'

const BUILD_ENV = {
  ...process.env,
  APP_ENV: 'production',
  APP_DEBUG: 'false',
  APP_KEY: process.env.APP_KEY || 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=',
  DB_CONNECTION: process.env.DB_CONNECTION || 'sqlite',
}

/** npm is a .cmd shim on Windows, which only a shell can run. */
const run = (command, args, env = process.env) =>
  execFileSync(command, args, { stdio: 'inherit', env, shell: isWindows && command !== php })

// Ctrl-C reaches the child processes too, and they stop. Without a handler Node
// would die with them before `finally` ran; with one, the clear still happens.
process.on('SIGINT', () => {})
process.on('SIGTERM', () => {})

try {
  run('npm', ['run', 'build'])
  for (const cache of ['config:cache', 'route:cache', 'view:cache']) {
    run(php, ['artisan', cache], BUILD_ENV)
  }
  console.log('\x1b[1;32m✓\x1b[0m Built')
} catch {
  process.exitCode = 1
} finally {
  try {
    execFileSync(php, ['artisan', 'optimize:clear'], { stdio: 'ignore' })
  } catch {
    // The build's own failure is the one worth reporting.
  }
}
