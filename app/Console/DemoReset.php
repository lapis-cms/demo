<?php

declare(strict_types=1);

namespace App\Console;

use FilesystemIterator;
use Lapis\Paths;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;
use Tempest\Console\Console;
use Tempest\Console\ConsoleCommand;
use Tempest\Console\ExitCode;
use Tempest\Console\Schedule;
use Tempest\Console\Scheduler\Every;

use function Tempest\env;

/**
 * The public demo starts over every DEMO_RESET_MINUTES (default 60; 0 = never):
 * its database and uploads go back to a clean snapshot, everyone is signed out.
 *
 *   ./lapis demo:snapshot     saves the clean state (./lapis demo:seed does it the first time)
 *   ./lapis demo:reset        starts over now
 *   cron: ./lapis schedule:run  checks every quarter hour whether a reset is due
 */
final readonly class DemoReset
{
    public const string SNAPSHOT = 'crumb-clean';

    public function __construct(
        private Console $console,
        private Paths $paths,
    ) {}

    #[ConsoleCommand(name: 'demo:snapshot', description: 'Saves the current content as the clean state the demo resets to')]
    public function snapshot(): ExitCode
    {
        $exit = $this->console->call('backup --name=' . self::SNAPSHOT);
        $this->stamp();

        return $exit === ExitCode::SUCCESS || $exit === 0 ? ExitCode::SUCCESS : ExitCode::ERROR;
    }

    #[ConsoleCommand(name: 'demo:reset', description: 'Puts the demo back to its clean snapshot (content, uploads, sessions)')]
    public function reset(): ExitCode
    {
        if (! $this->hasSnapshot()) {
            $this->console->error('No clean snapshot yet: run ./lapis demo:seed, then ./lapis demo:snapshot.');

            return ExitCode::INVALID;
        }

        try {
            $this->restore(self::SNAPSHOT);
        } catch (RuntimeException) {
            return ExitCode::ERROR;
        }

        $this->stamp();
        $this->console->success('The demo starts over. Next reset: ' . (self::next() ?? 'never'));

        return ExitCode::SUCCESS;
    }

    public function hasSnapshot(): bool
    {
        return is_file($this->paths->storage('backups', self::SNAPSHOT . '.tar.gz'));
    }

    /** @throws RuntimeException when the snapshot cannot be restored */
    public function restore(string $snapshot): void
    {
        // Uploads first: the restore copies the snapshot's files back, visitors' uploads go.
        self::emptyDirectory($this->paths->uploads());

        $exit = $this->console->call("backup:restore {$snapshot} --force");

        if ($exit !== ExitCode::SUCCESS && $exit !== 0) {
            throw new RuntimeException("Could not restore the snapshot: {$snapshot}");
        }

        // Everyone signed in is signed out (the accounts are public on /demo).
        self::emptyDirectory($this->paths->cache('tempest') . '/sessions');
    }

    /** Called by ./lapis schedule:run; resets once the interval has passed. */
    #[Schedule(Every::QUARTER)]
    #[ConsoleCommand(name: 'demo:reset-if-due', description: 'Resets the demo when DEMO_RESET_MINUTES have passed (for the scheduler)', hidden: true)]
    public function resetIfDue(): ExitCode
    {
        $minutes = self::minutes();
        $last = self::lastReset();

        if ($minutes === 0 || $last !== null && (time() - $last) < ($minutes * 60)) {
            return ExitCode::SUCCESS;
        }

        return $this->reset();
    }

    /** The interval in minutes; 0 switches the resets off. */
    public static function minutes(): int
    {
        $value = (string) env('DEMO_RESET_MINUTES', default: '');

        return max(0, $value === '' ? 60 : (int) $value);
    }

    /** When the next reset comes, e.g. "14:00 UTC", or null when resets are off. */
    public static function next(): ?string
    {
        $minutes = self::minutes();

        if ($minutes === 0) {
            return null;
        }

        // The scheduler checks every quarter hour: the reset comes at the first check after the interval.
        $due = (self::lastReset() ?? time()) + ($minutes * 60);
        $due = (int) (ceil($due / 900) * 900);

        return gmdate('H:i', max($due, (int) (ceil(time() / 900) * 900))) . ' UTC';
    }

    private static function stampFile(): string
    {
        return \Tempest\Container\get(Paths::class)->cache('demo-last-reset');
    }

    private static function lastReset(): ?int
    {
        $file = self::stampFile();

        return is_file($file) ? (int) file_get_contents($file) : null;
    }

    private function stamp(): void
    {
        file_put_contents(self::stampFile(), (string) time(), LOCK_EX);
    }

    private static function emptyDirectory(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }

        /** @var SplFileInfo $item */
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $item) {
            $item->isDir() && ! $item->isLink() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }
    }
}
