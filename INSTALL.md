# Quick Start Guide

## Installation Steps

1. **Upload the Plugin**
   - Copy the entire `wp-markdown-comments` folder to your WordPress plugins directory: `/wp-content/plugins/`
   - Or upload as a ZIP file through WordPress admin: **Plugins → Add New → Upload Plugin**

2. **Activate the Plugin**
   - Go to **Plugins** in your WordPress admin panel
   - Find "WP Markdown Comments" in the list
   - Click **Activate**

3. **Configure Settings** (Optional)
   - Navigate to **Settings → Markdown Comments**
   - Enable/disable features as needed:
     - ✅ Enable Markdown (default: ON)
     - ✅ Live Preview (default: ON)
     - ✅ Show Toolbar (default: ON)
   - Customize allowed HTML tags if needed

4. **Test It Out**
   - Go to any post with comments enabled
   - You'll see a Markdown toolbar and notice above the comment field
   - Try typing some Markdown:
     ```
     **Hello** *world*!
     ```
   - Click "Preview" to see how it will look
   - Submit your comment!

## Quick Markdown Reference

| You Type                | You Get              |
|-------------------------|----------------------|
| `**bold**`              | **bold**             |
| `*italic*`              | *italic*             |
| `` `code` ``            | `code`               |
| `[link](url)`           | [link](#)            |
| `## Heading`            | Heading (h2)         |
| `> quote`               | Quote block          |
| `- list item`           | Bullet list          |
| `~~strikethrough~~`     | ~~strikethrough~~    |

## Troubleshooting

### Markdown toolbar not showing
- Check that "Show Toolbar" is enabled in settings
- Make sure you're on a post/page where comments are open
- Clear your browser cache

### Preview not working
- Verify JavaScript is not blocked
- Check browser console for errors
- Ensure "Live Preview" is enabled in settings

### Comments not formatting
- Confirm "Enable Markdown" is checked in settings
- Check that you're viewing comments on the frontend (not in admin)

## Need Help?

- Check the full README.md for detailed documentation
- Review the Markdown syntax guide in **Settings → Markdown Comments**
