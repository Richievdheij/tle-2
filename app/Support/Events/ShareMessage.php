<?php

declare(strict_types=1);

namespace App\Support\Events;

use App\Models\Event;
use Illuminate\Support\Str;

/**
 * The ready-made post for a link, the same in every app, and the address that opens it there.
 */
final readonly class ShareMessage
{
    /** Keeps the post with the longest title and location within the 280 characters of X. */
    private const int MAX_NAME = 60;

    private function __construct(
        public string $title,
        public string $intro,
        public string $text,
        public string $url,
    ) {}

    /**
     * The result of an event. No totals, because a small number puts people off, and never the name of a participant.
     */
    public static function forImpact(Event $event): self
    {
        return self::fromParagraphs('Look what we did together at '.$event->title, route('events.impact', $event), [
            'Look what we did together at '.Str::limit($event->title, self::MAX_NAME).'!',
            'Everyone who joined made a difference.',
        ], 'See the result:');
    }

    /**
     * An invitation to the next event, or to the list when nothing is planned.
     */
    public static function forInvitation(?Event $event): self
    {
        if (! $event instanceof Event) {
            $url = route('events.index');

            return self::fromParagraphs('Join me at a clean-up', $url, ['Join me at a clean-up!'], 'Pick an event near you:');
        }

        $url = route('events.show', $event);

        return self::fromParagraphs('Join me at '.$event->title, $url, [
            'Join me at '.Str::limit($event->title, self::MAX_NAME).'!',
            $event->starts_at->format('D j M, H:i')."\n".Str::limit($event->location, self::MAX_NAME),
        ], 'Sign up here:');
    }

    /**
     * Facebook and LinkedIn take only a link, so their button copies the text to paste.
     *
     * @return list<array{name: string, icon: string, href: string, takesText: bool}>
     */
    public function channels(): array
    {
        $text = rawurlencode($this->text);
        $url = rawurlencode($this->url);
        $mail = 'mailto:?subject='.rawurlencode($this->title).'&body='.rawurlencode(str_replace("\n", "\r\n", $this->text));

        return [
            ['name' => 'WhatsApp', 'icon' => 'whatsapp', 'href' => "https://wa.me/?text={$text}", 'takesText' => true],
            ['name' => 'X', 'icon' => 'x', 'href' => "https://x.com/intent/post?text={$text}", 'takesText' => true],
            ['name' => 'Facebook', 'icon' => 'facebook', 'href' => "https://www.facebook.com/sharer/sharer.php?u={$url}", 'takesText' => false],
            ['name' => 'LinkedIn', 'icon' => 'linkedin', 'href' => "https://www.linkedin.com/sharing/share-offsite/?url={$url}", 'takesText' => false],
            ['name' => 'Email', 'icon' => 'mail', 'href' => $mail, 'takesText' => true],
        ];
    }

    /**
     * @param  list<string>  $paragraphs
     */
    private static function fromParagraphs(string $title, string $url, array $paragraphs, string $callToAction): self
    {
        $intro = implode("\n\n", $paragraphs);

        return new self(
            title: $title.' | OceanCleanse',
            intro: $intro,
            text: implode("\n\n", [$intro, "{$callToAction}\n{$url}", 'OceanCleanse']),
            url: $url,
        );
    }
}
