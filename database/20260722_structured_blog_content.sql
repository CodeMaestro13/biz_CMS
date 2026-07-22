ALTER TABLE `blog_posts`
  ADD COLUMN IF NOT EXISTS `category` VARCHAR(120) NOT NULL DEFAULT 'Business & Compliance' AFTER `title`,
  ADD COLUMN IF NOT EXISTS `toc_text` LONGTEXT NULL AFTER `content_html`,
  ADD COLUMN IF NOT EXISTS `faq_json` LONGTEXT NULL AFTER `toc_text`;

UPDATE `blog_posts` SET `category`='FSSAI & Food Business'
WHERE `slug`='fssai-license-new-rules-2026';
UPDATE `blog_posts` SET `category`='Business Registration'
WHERE `slug`='licenses-required-start-business-maharashtra';
UPDATE `blog_posts` SET `category`='Trademark & Brand Protection'
WHERE `slug`='trademark-registration-online-brand-protection';
