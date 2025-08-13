# Bookstore Theme

Custom Drupal theme providing enhanced frontend for homepage and products catalog.

## Features
- Hero section on homepage with CTA buttons.
- Responsive product card grid with gradient accent styles.
- Product teaser & full view template overrides.
- View template override for products catalog (expects a View machine name `products`).
- Lightweight JS behavior for small UI enhancements.

## Enabling
### Standard (outside DDEV)
```
./vendor/bin/drush cr
./vendor/bin/drush then bookstore_theme -y
./vendor/bin/drush config-set system.theme default bookstore_theme -y
./vendor/bin/drush cr
```

### Using DDEV
You can run Drush directly via DDEV without entering the container:
```
ddev drush cr
ddev drush then bookstore_theme -y
ddev drush config-set system.theme default bookstore_theme -y
ddev drush cr
```
Or open a shell first:
```
ddev ssh
drush cr && drush then bookstore_theme -y && drush config-set system.theme default bookstore_theme -y && drush cr
```

### Enable Twig debug (DDEV local only)
Create or edit `web/sites/default/services.local.yml`:
```
parameters:
	twig.config:
		debug: true
		auto_reload: true
		cache: false
```
Then copy/merge into `settings.local.php` if not already included and ensure `settings.php` has:
```
if (file_exists($app_root . '/' . $site_path . '/settings.local.php')) {
	include $app_root . '/' . $site_path . '/settings.local.php';
}
```
Rebuild caches:
```
ddev drush cr
```

## Template Suggestions
If your product content type machine name differs (e.g. `book`), rename:
- `node--product.html.twig`
- `node--product--teaser.html.twig`

to match your content type (e.g. `node--book.html.twig`). Clear cache after renaming.

## Products View Override
The file `templates/views-view--products.html.twig` matches a View with machine name `products`. If your display is a page display with ID `page_1`, you can create a more specific template:
`views-view--products--page-1.html.twig`

## Development Notes
- Twig debug recommended in local dev to verify template suggestions.
- Add SCSS/build tooling if needed; currently plain CSS for simplicity.

## Next Steps
- Integrate real filter logic (JS reading data attributes) or use exposed filters block styled as chips.
- Add accessibility review (focus states already implicit but can be improved).
- Add dark/light theme toggle (CSS variables structure ready).
