# BizRegistro Blog CMS

The CMS is available at `/blog-admin` and stores its data through the `admin`
database group in `application/config/database.php`.

## New environment setup

1. Create the database configured by the `admin` connection group.
2. From the project directory run:

   ```powershell
   C:\xampp\php\php.exe index.php blog_migrate setup your-admin@example.com
   C:\xampp\php\php.exe index.php blog_migrate
   ```

3. Save the generated temporary password securely and change it through
   **Blog CMS → My account** immediately after signing in.

`database/blog_cms.sql` can be imported manually instead of running `setup`,
but an administrator record must then be created with a PHP `password_hash()`.

## Publishing behavior

- Drafts are accessible only through their unguessable preview link.
- Scheduled posts return 404 until their publication time, then become public
  automatically on the first public or CMS request.
- Published slugs are locked to preserve existing URLs.
- Trashed posts are hidden and can be restored from the dashboard.
- Prior versions are stored under **Revision history**.

## Media

JPG, PNG, and WebP images up to 5 MB are accepted. Files are MIME-checked,
renamed, and stored in `uploads/blog-media`. Script execution and directory
listing are disabled in that directory.

## Deployment notes

- Ensure Apache `mod_rewrite` is enabled so `/sitemap.xml` reaches the dynamic
  sitemap controller.
- Ensure `uploads/blog-media` is writable by the web server.
- Use HTTPS in production; the application detects HTTPS directly or through
  `X-Forwarded-Proto` and marks session cookies secure accordingly.
- Back up the CMS database and blog-media directory together.
