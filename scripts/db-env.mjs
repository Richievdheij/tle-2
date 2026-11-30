/**
 * Run a command with ONLY the database credentials added to its environment.
 *
 *   node scripts/db-env.mjs <command> [args...]
 *
 * `composer test:integration` runs every step through this. Sourcing the whole
 * env file instead would be wrong, and the way it is wrong is worth writing down
 * because it is invisible:
 *
 * PHPUnit's <env name="X" value="y"/> does NOT overwrite a variable the process
 * already has. That is exactly why forcing DB_CONNECTION=mysql here works at
 * all — but it cuts both ways. Sourcing .env also exports APP_ENV=local,
 * SESSION_DRIVER=database and CACHE_STORE=database, so every test setting in
 * phpunit.xml is silently ignored: CSRF verification switches back on and the
 * whole POST half of the suite fails with 419, for a reason that has nothing to
 * do with the database the gate was meant to test.
 *
 * So: five keys, and nothing else crosses over.
 *
 * Precedence is process environment first, then the local env file, then a
 * default. That one order serves both callers — CI supplies DB_* through the
 * service container's env, a laptop supplies them through .env.
 */

import { spawnSync } from 'node:child_process'
import { readEnvFile, unquote } from './lib/dotenv.mjs'
import { php } from './lib/site.mjs'

const file = readEnvFile('.env')

const resolve = (key, fallback) => {
  const fromProcess = process.env[key]
  if (fromProcess !== undefined && fromProcess !== '') return fromProcess
  const fromFile = unquote(file[key] ?? '')
  return fromFile !== '' ? fromFile : fallback
}

const testDatabase = (name) => (name.endsWith('_testing') ? name : `${name}_testing`)

const values = {
  // Read by tests/Feature/DatabaseConnectionTest.php. Deliberately not declared
  // in phpunit.xml, so it arrives from here and nowhere else.
  EXPECTED_DB_DRIVER: 'mysql',
  DB_CONNECTION: 'mysql',
  DB_HOST: resolve('DB_HOST', '127.0.0.1'),
  DB_PORT: resolve('DB_PORT', '3306'),
  // Its own database, never the one you develop in: the suite wipes it.
  DB_DATABASE: testDatabase(resolve('DB_DATABASE', 'tle_2')),
  DB_USERNAME: resolve('DB_USERNAME', 'root'),
  DB_PASSWORD: resolve('DB_PASSWORD', ''),
}

const [command, ...args] = process.argv.slice(2)

if (!command) {
  console.error('Usage: node scripts/db-env.mjs <command> [args...]')
  process.exit(1)
}

// No shell, so a password may contain anything. `php` is the binary Composer
// runs on, where `php` on Windows may be a .bat shim spawnSync cannot start.
const result = spawnSync(command === 'php' ? php : command, args, {
  stdio: 'inherit',
  env: { ...process.env, ...values },
})

process.exitCode = result.status ?? 1
