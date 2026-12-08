# Tailwind

You can use Tailwind in any Blade file. Put `tw:` in front of every class:

```html
<div class="tw:grid tw:gap-4 tw:tablet:grid-cols-2 tw:bg-(--color-bg-surface)"></div>
```

A class without `tw:` is one of our own SCSS classes, such as `container`.

## After pulling

Run `composer run refresh` once, then `composer run dev`. If Vite says that
`@tailwindcss/vite` is missing, run `npm install`.

Changes show up live. Made a new Blade file and its classes do nothing? Restart
`composer run dev` once, so Tailwind finds the file.

## How to write it

| You want           | Write                                         |
| ------------------ | --------------------------------------------- |
| A normal class     | `tw:flex`, `tw:gap-4`, `tw:-mt-8`             |
| Hover or focus     | `tw:hover:underline`                          |
| From 768px and up  | `tw:tablet:flex-row`                          |
| From 1280px and up | `tw:desktop:grid-cols-3`                      |
| From 1920px and up | `tw:wide:grid-cols-4`                         |
| A colour           | `tw:bg-(--color-bg-primary)`                  |
| Rounded corners    | `tw:rounded-(--radius-sm)`                    |
| Our page width     | `container` (our own class, so without `tw:`) |

`tw:` always comes first: `tw:hover:flex`, not `hover:tw:flex`.

## What does not work

- `sm:`, `md:`, `lg:` and `xl:`. Use `tablet`, `desktop` and `wide`.
- Tailwind colours such as `tw:bg-blue-500`. Use a colour from
  `resources/scss/tokens/_color.scss`.
- Class names built from pieces, such as `tw:gap-{{ $size }}`. Tailwind only finds
  class names that are written out in full.

## Do not

- Add `@vite(...)` to a page. The layout already loads everything.
- Import Tailwind in `app.css`. The setup is in `resources/css/tailwind.css`.
