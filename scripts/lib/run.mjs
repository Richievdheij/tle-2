import { execFileSync } from 'node:child_process'
import { isAbsolute } from 'node:path'

const isWindows = process.platform === 'win32'

/** An argument cmd.exe would split or interpret, so it goes in double quotes. */
const quote = (argument) =>
  /[\s"&|<>^()%!]/.test(argument) ? `"${argument.replace(/"/g, '""')}"` : argument

/**
 * Run a command, its output shown in this terminal unless `options.stdio` says
 * otherwise. Throws when it exits non-zero, with `commandLine` set for the message.
 *
 * On Windows `composer`, `npm`, `herd` and Herd's `php` are .bat/.cmd shims, which
 * Node can only start through cmd.exe. The command line is built here rather than
 * with `shell: true`, which Node 24 warns about (DEP0190) on every call. An
 * absolute path — Composer's PHP_BINARY — is a real .exe and starts directly.
 */
export function run(command, args = [], options = {}) {
  const commandLine = [command, ...args].join(' ')

  try {
    if (!isWindows || isAbsolute(command)) {
      return execFileSync(command, args, { stdio: 'inherit', ...options })
    }

    return execFileSync(
      process.env.ComSpec || 'cmd.exe',
      ['/d', '/s', '/c', `"${[command, ...args].map(quote).join(' ')}"`],
      { stdio: 'inherit', windowsVerbatimArguments: true, ...options },
    )
  } catch (error) {
    error.commandLine = commandLine
    throw error
  }
}
