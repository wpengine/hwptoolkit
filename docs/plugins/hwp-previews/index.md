---
title: "HWP Previews"
description: "HWP Previews plugin enables seamless preview functionality for headless WordPress applications, allowing content creators to preview their changes in the frontend application before publishing."
---

**HWP Previews** is a headless preview solution for WordPress that provides fully configurable preview URLs via a settings interface.

This plugin bridges the preview gap in headless WordPress architectures, allowing content creators to preview their changes in the front-end application before publishing.

## Key Features

### Framework Agnostic

The plugin works with any front-end framework (Next.js, Nuxt, React, Vue, etc.) and data-fetching method (WPGraphQL, REST API, or custom endpoints).

### Per Post Type Configuration

Configure preview behavior independently for each public post type:

* Enable or disable previews
* Define custom URL templates with dynamic parameters
* Choose between iframe or new tab preview modes
* Allow draft posts as parents for hierarchical types

### Dynamic URL Templates

Use placeholder tokens to build context-rich preview URLs:

* `{ID}` - Post ID
* `{author_ID}` - Post author's user ID
* `{status}` - Post status (draft, pending, etc.)
* `{slug}` - Post slug
* `{parent_ID}` - Parent post ID (for hierarchical types)
* `{type}` - Post type slug
* `{template}` - Template filename

### Extensible Architecture

Extend the plugin through WordPress hooks and filters to add custom parameters, modify settings, or integrate with other plugins.

### Faust.js Integration

Automatic integration with Faust.js that pre-configures preview URLs and removes conflicts while maintaining existing workflows.

***

## Setup

Once the plugin is installed and activated, you can configure it under Settings > HWP Previews.

By default, no post types are configured unless you have Faust.js installed, which triggers automatic configuration.

### Quick Start

| Step | Action | Description |
| ---- | ------ | ----------- |
| 1 | Navigate to Settings | Go to **Settings > HWP Previews** in WordPress admin |
| 2 | Choose a post type | Click the tab for the post type (Posts, Pages, etc.) |
| 3 | Enable previews | Check "Enable HWP Previews" |
| 4 | Set preview URL | Enter your front-end preview endpoint with parameters |
| 5 | Save and test | Save changes and click Preview on any post |

### Basic Configuration

For each public post type, you can configure:

* **Enable HWP Previews**: Master switch to enable preview functionality for the post type
* **Preview URL Template**: The URL template with dynamic parameters that redirects to your front-end
* **Load Previews in Iframe**: Display preview within the WordPress editor or open in a new tab
* **Allow All Statuses as Parent**: (Hierarchical types only) Allow draft/pending posts as parents

![Basic Configuration](how-to/configure-previews/hwp-previews-post-settings.png)

> [!NOTE]  
> Settings are cached for performance. Changes may require clearing your object cache.

## Project Structure

```text
hwp-previews/
├── src/                        # Main plugin source code
│   ├── Admin/                  # Admin settings, menu, and settings page logic
│   │   └── Settings/           # Settings fields and form manager
│   ├── Hooks/                  # WordPress hooks and filters
│   ├── Integration/            # Framework integrations (Faust.js)
│   ├── Preview/                # Preview URL resolver, parameters, and services
│   ├── Updates/                # Client for the WP Engine plugin updates API
│   ├── Plugin.php              # Main plugin class (entry point)
│   └── Autoloader.php          # PSR-4 autoloader
├── examples/                   # Example front-end integrations
│   ├── hwp-preview-wpgraphql/  # Next.js + WPGraphQL example
│   └── hwp-preview-rest/       # Next.js + REST API example
├── tests/                      # Test suites
│   ├── wpunit/                 # WPBrowser/Codeception unit tests
└─  └── e2e/                    # End-to-end tests
```

***

## Front-End Integration

HWP Previews is framework and API agnostic. You can integrate it with any front-end application and data-fetching method (WPGraphQL, REST API, or custom endpoints).

### Example Implementations

We provide working examples in the `examples/` directory:

* **[hwp-preview-wpgraphql](https://github.com/wpengine/hwptoolkit/tree/main/plugins/hwp-previews/examples/hwp-preview-wpgraphql)**: Next.js with WPGraphQL using Draft Mode
* **[hwp-preview-rest](https://github.com/wpengine/hwptoolkit/tree/main/plugins/hwp-previews/examples/hwp-preview-rest)**: Next.js App Router with REST API

### Framework-Specific Preview Guides

To implement previews from scratch, refer to your framework's documentation:

* [Next.js Draft Mode (Pages Router)](https://nextjs.org/docs/pages/guides/draft-mode)
* [Next.js Draft Mode (App Router)](https://nextjs.org/docs/app/guides/draft-mode)
* [Nuxt usePreviewMode](https://nuxt.com/docs/api/composables/use-preview-mode)

## Using With Faust.js

HWP Previews automatically integrates with [Faust.js](https://faustjs.org/) when both plugins are active. See the [Integrate with Faust.js](how-to/integrate-with-faust/index.md) guide for details.

## Updates

The plugin checks the WP Engine plugin updates API for new versions, so new releases show up on the Plugins and Updates screens in wp-admin like any other plugin update, and you can turn on auto-updates for it. The plugin's `Update URI` header points at the updates API, so WordPress.org is never used for this plugin.

The check runs when WordPress checks for plugin updates. It requests `https://wpe-plugin-updates.wpengine.com/hwp-previews/info.json` and caches the response for five hours. If the API can't be reached, nothing changes and WordPress tries again on its next update check.

If you manage the plugin with Composer, keep updating it with Composer so `composer.lock` stays in sync. wp-admin will still show available updates.

## Uninstallation

By default, HWP Previews preserves all settings when the plugin is deactivated to prevent accidental data loss.

If you would like to remove all plugin settings and data, you must set the PHP constant before you uninstall the plugin:

```php
define( 'HWP_PREVIEWS_UNINSTALL_PLUGIN', true );
```

You can add this constant to your `wp-config.php` file if you want to enable automatic cleanup during uninstallation.

## Contributing

If you feel like something is missing or you want to add documentation, we encourage you to contribute! Please check out our [Contributing Guide](https://github.com/wpengine/hwptoolkit/blob/main/CONTRIBUTING.md) for more details.
