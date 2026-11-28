=== ShortCut and Dummy Text Generator – build block layouts in seconds ===
Contributors: bplugins, abuhayat, muradwahid
Tags: block, lorem ipsum, dummy content, emmet, content generator
Tested up to: 6.9
Stable tag: 1.0.1
Requires PHP: 7.4
Requires at least: 6.5
Donate link: https://gum.co/wpdonate/
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html 

Generate Gutenberg blocks and lorem ipsum dummy text instantly with Emmet-like shorthand. Type an abbreviation, press Tab, get real blocks. 

== Description ==

**Stop clicking through the block inserter – scaffold entire Gutenberg layouts with dummy text in a single keystroke.**

### Why ShortCut and Dummy Text Generator?

Building repetitive layouts block by block is slow. **ShortCut and Dummy Text Generator** adds a Gutenberg block that lets you scaffold content at speed: type an abbreviation – just like Emmet in code editors – press **Tab** or **Enter**, and the block instantly expands into proper WordPress core blocks: paragraphs, headings, lists, tables, groups, quotes, and more.

Write `ul>li*5>lorem6` and get a five-item list with six words of lorem ipsum per item in one keystroke. Need a heading, a paragraph, and a list together? Chain them with commas and generate all three at once.

### Free Features

- **Emmet-Like Abbreviations:** Expand shorthand like `p>lorem10` into real core blocks with Tab or Enter.
- **Lorem Ipsum on Demand:** `lorem` gives 20 words; append a number (`lorem5`, `lorem50`) for exact word counts.
- **Repeat & Nest:** Use `*N` to repeat elements and `>` to nest them – build lists, tables, and groups instantly.
- **Sibling Blocks:** Separate patterns with commas to create multiple blocks in one go.
- **Real Text Support:** Type your own text after `>` (e.g. `h2>My Title`) instead of lorem ipsum.
- **Replace or Insert Mode:** Choose whether the block replaces itself or keeps itself in place for more generating.
- **Unlimited Use:** Add as many instances as you need across any post or page.

### How to Use

1. Add the **ShortCut and Dummy Text Generator** block anywhere in the Gutenberg editor.
2. Type an abbreviation in the input field.
3. Press **Tab** or **Enter**.
4. The block either **replaces itself** with the generated blocks (default) or **inserts the new blocks after itself** – controlled by the toggle in the sidebar.

### Abbreviation Syntax

**Lorem ipsum text**

- `lorem` → 20 words of lorem ipsum
- `lorem5` → 5 words of lorem ipsum

**Single elements**

- `p>lorem10` → Paragraph with 10 lorem words
- `h2>lorem5` → H2 heading with 5 lorem words
- `h1` through `h6` are all supported

**Repeating elements**

Use `*N` to repeat a tag N times:

- `ul>li*3>lorem4` → Unordered list with 3 items, each 4 words
- `ol>li*4>lorem6` → Ordered list with 4 items, each 6 words
- `table>tr*3>td*4>lorem3` → Table with 3 rows and 4 columns

**Nesting**

Use `>` to nest elements:

- `group>h2>lorem5` → Group block containing an H2 heading
- `div>p>lorem20` → Group block containing a paragraph
- `blockquote>p>lorem15` → Quote block with a paragraph inside

**Sibling elements**

Use `,` to create multiple sibling blocks in one go:

- `h2>My Title, p>lorem20` → An H2 heading followed by a paragraph
- `h3>lorem4, ul>li*3>lorem5, p>lorem10` → Heading, list, and paragraph

**Complex combinations**

- `group>h2>lorem5, p>lorem20` → Group block with a heading and paragraph
- `table>tr*2>td*3>lorem4` → 2×3 table filled with lorem ipsum

### Supported Block Types

| Abbreviation tag | Gutenberg block |
|---|---|
| `p` | `core/paragraph` |
| `h1` – `h6` | `core/heading` |
| `ul` | `core/list` (unordered) |
| `ol` | `core/list` (ordered) |
| `table` | `core/table` |
| `group` / `div` | `core/group` |
| `blockquote` | `core/quote` |
| `pre` | `core/preformatted` |

### Use Cases

- **Theme & Plugin Developers:** Fill test pages with realistic block structures in seconds.
- **Designers:** Mock up page layouts with placeholder text before real content arrives.
- **Content Teams:** Scaffold recurring article structures (heading + list + paragraph) instantly.
- **Agencies:** Speed up staging-site builds with ready-made dummy content.

Did you like this plugin? Dislike it? Have a feature request? [Please share your feedback with us](mailto:support@bplugins.com 'Send feedback')

### Check out our other WordPress Plugins

**[Html5 Audio Player](https://bplugins.com/products/html5-audio-player)** – Best audio player plugin for WordPress.

**[Html5 Video Player](https://bplugins.com/products/html5-video-player)** – Best video player plugin for WordPress.

**[PDF Poster](https://bplugins.com/products/pdf-poster)** – A fully-featured PDF Viewer Plugin for WordPress.

**[Document Embedder](https://bplugins.com/products/document-embedder)** – Best WordPress Document Embedder Plugin.

**[3D Viewer](https://bplugins.com/products/3d-viewer)** – Display interactive 3D models on the web.

**[Advanced Post Block](https://bplugins.com/products/advanced-post-block)** – Best Post Display Plugin for WordPress.

== Installation ==

**From your WordPress dashboard (recommended):**

1. Go to **Plugins → Add New**.
2. Search for **"ShortCut and Dummy Text Generator"**.
3. Click **Install Now**, then **Activate**.
4. Add the block from the **+** inserter in any post or page.

**Manual installation:**

1. Download the plugin `.zip` file.
2. Go to **Plugins → Add New → Upload Plugin**.
3. Choose the zip file and click **Install Now**, then activate the plugin.
4. Alternatively, unzip and upload the plugin folder to `/wp-content/plugins/` via FTP and activate it through the **Plugins** menu.

== Frequently Asked Questions ==

= What does this plugin do? =

It adds a special Gutenberg block where you can type Emmet-like abbreviations (e.g. `ul>li*3>lorem5`) and expand them into real WordPress core blocks by pressing Tab or Enter.

= Which Gutenberg blocks can it generate? =

It generates standard core blocks: paragraph, headings (H1–H6), ordered and unordered lists, tables, groups, quotes, and preformatted text.

= Does it work with any WordPress theme? =

Yes. The block only runs inside the Gutenberg editor and generates standard core blocks, so it is compatible with any theme.

= What happens to the ShortCut block after I expand an abbreviation? =

By default the block replaces itself with the generated blocks. If you turn off the **Replace block on Tab/Enter** toggle in the sidebar, the generated blocks are inserted without removing this block so you can keep generating more content.

= Can I generate multiple block types at once? =

Yes. Separate patterns with a comma: `h2>My Heading, p>lorem20, ul>li*3>lorem4` creates a heading, a paragraph, and a list in one keystroke.

= How do I control the number of lorem ipsum words? =

Append a number to `lorem`: `lorem10` gives 10 words, `lorem50` gives 50 words. Using `lorem` alone defaults to 20 words.

= Can I use real text instead of lorem ipsum? =

Yes. Just type your own text after `>`. For example, `h2>Hello World` creates an H2 heading with the text "Hello World".

= Does the generated content stay if I deactivate the plugin? =

Yes. The plugin outputs standard WordPress core blocks, so the generated content is regular editor content that does not depend on the plugin.

= How many times can I use the block? =

Unlimited. Add as many instances as you need across any post or page.

= Where can I get support? =

Post your questions on the [WordPress support forum](https://wordpress.org/support/plugin/bplugins-lorem-generator/) or email [support@bplugins.com](mailto:support@bplugins.com).

== Source Code ==

Source code is publicly available on GitHub for review, study, and contributions:

https://github.com/bplugins/lorem-ipsum

== Changelog ==

= 1.0.1 =
* Re-write readme.
* Change Plugin name.

= 1.0.0 =
* Initial release
