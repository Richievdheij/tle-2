<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Event;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * The thank-you a host sends when they publish their event: their own words and the way to the impact page.
 */
class ThankYouMail extends Mailable
{
    private const int PHOTO_WIDTH = 1200;

    private const int PHOTO_HEIGHT = 720;

    private const int TEASER_MIN = 80;

    private const int TEASER_MAX = 240;

    private const int FADING_WORDS = 4;

    /**
     * @param  'joined'|'signed-up'|'donated'  $role  How this person helped: took part, signed up but missed it, or donated.
     */
    public function __construct(
        public readonly Event $event,
        public readonly ?string $name,
        public readonly string $role,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Look what we did together at '.$this->event->title.' 🌊');
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.thank-you',
            text: 'mail.thank-you-text',
            with: [
                'firstName' => $this->name === null ? null : Str::before(trim($this->name), ' '),
                'host' => $this->event->host,
                'teaser' => $this->teaser(),
                'photoCount' => $this->event->photos()->count(),
                'photo' => $this->photo(),
            ],
        );
    }

    /**
     * About half of the host's words, so the rest is read on the impact page. The last words fade out.
     *
     * @return array{text: string, fading: list<string>}|null
     */
    private function teaser(): ?array
    {
        // Fresh from the database: the event may still hold the results from before they were saved.
        $results = $this->event->results()->first();
        $words = preg_split('/\s+/', trim((string) ($results?->message ?: $results?->summary))) ?: [];
        $words = array_values(array_filter($words, filled(...)));

        if ($words === []) {
            return null;
        }

        $length = mb_strlen(implode(' ', $words));
        $target = min(self::TEASER_MAX, max(self::TEASER_MIN, intdiv($length, 2)));
        $shown = [];

        foreach ($words as $word) {
            $shown[] = $word;

            if (mb_strlen(implode(' ', $shown)) >= $target || count($shown) >= count($words) - 1) {
                break;
            }
        }

        $fadeFrom = max(0, count($shown) - self::FADING_WORDS);

        return [
            'text' => implode(' ', array_slice($shown, 0, $fadeFrom)),
            'fading' => array_slice($shown, $fadeFrom),
        ];
    }

    /**
     * The cover photo as a JPEG, cut to one size, with the waves at the bottom running into the white of the mail.
     */
    private function photo(): string
    {
        $source = file_get_contents($this->photoPath()) ?: '';
        $image = @imagecreatefromstring($source);
        $waves = imagecreatefrompng(public_path('images/mail/wave-photo.png'));

        if ($image === false || $waves === false) {
            return $source;
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $scale = max(self::PHOTO_WIDTH / $width, self::PHOTO_HEIGHT / $height);
        $cropWidth = (int) round(self::PHOTO_WIDTH / $scale);
        $cropHeight = (int) round(self::PHOTO_HEIGHT / $scale);

        $photo = imagecreatetruecolor(self::PHOTO_WIDTH, self::PHOTO_HEIGHT);
        imagecopyresampled($photo, $image, 0, 0, intdiv($width - $cropWidth, 2), intdiv($height - $cropHeight, 2), self::PHOTO_WIDTH, self::PHOTO_HEIGHT, $cropWidth, $cropHeight);
        imagecopy($photo, $waves, 0, self::PHOTO_HEIGHT - imagesy($waves), 0, 0, imagesx($waves), imagesy($waves));

        ob_start();
        imagejpeg($photo, null, 82);

        return (string) ob_get_clean();
    }

    /**
     * The cover photo, else the event's own photo, else the ocean.
     */
    private function photoPath(): string
    {
        $disk = Storage::disk('public');

        foreach ([$this->event->photos()->value('path'), $this->event->image_path] as $path) {
            if (is_string($path) && $path !== '' && $disk->exists($path)) {
                return $disk->path($path);
            }
        }

        return public_path('images/mail/ocean.jpg');
    }
}
