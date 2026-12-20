# Frontend snapshot

This folder is a separate copy of the website's frontend files. It does not replace or modify the Laravel application's original files.

- `resources/views/` contains the Blade page templates.
- `resources/css/` and `resources/js/` contain the frontend styles and JavaScript.
- `public/` contains frontend assets used by those pages.
- `package.json` and `vite.config.js` are copies of the frontend asset tooling configuration.

The Blade templates use Laravel routes, authentication, and helpers, so they still require the existing Laravel application to render as website pages. The original, active files remain in the repository's root `resources/` and `public/` directories.
