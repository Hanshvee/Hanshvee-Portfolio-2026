# Hanshvee Portfolio

A personal technical portfolio for Hanshvee Aditya Patil, built as a custom WordPress block theme. It uses `theme.json`, HTML templates, plain PHP, CSS, and a small JavaScript file. There is no page builder, npm build, or Composer step.

The home page is one long page: Hero, About, Featured projects, Experience, Technical skills, Education, Certifications & achievements, Beyond coding, and Contact.

## Why projects live in the theme

The project post type is registered by the theme, not by a plugin. Activating the theme is the only install step, and the card markup belongs with the design. The tradeoff is that the Projects screen disappears if this theme is switched off. The posts stay in the database.

Each project has a summary, tech stack, GitHub URL, live demo URL, and metrics. The live demo field is left blank when the content reference has no demo. Home-page cards are the published projects, in menu order.

## Install in LocalWP

This folder is already the theme directory:

`wp-content/themes/hanshvee-portfolio`

1. In wp-admin, go to Appearance → Themes and activate **Hanshvee Portfolio**.
2. While logged in, open the site home page or the Dashboard. The theme adds the project posts on that visit and shows a one-time admin notice.
3. Go to Settings → Permalinks, choose **Post name**, and click Save.
4. Settings → Reading can stay on **Your latest posts**. `templates/front-page.html` is the home page either way.
5. Optional: Settings → General, set the site title to `Hanshvee Aditya Patil` and the tagline to `Software Developer`. The theme already sets the home browser title.

The `source/` folder is git-ignored on purpose. It is a private content reference. Do not copy it into the theme, and do not commit it.

## Resume file

The Download resume button expects this exact file:

`assets/hanshvee-patil-resume.pdf`

The theme does not include the PDF. Put your file there with that filename. Until you do, the button is a placeholder link and the file will 404.

## Profile photo, featured images, and link previews

None of these images ship with the theme. Add only files you actually have.

| File | Suggested size | Used for |
| --- | --- | --- |
| `screenshot.png` | 1200×900 | Appearance → Themes thumbnail. Put it in the theme root. |
| `assets/og-image.png` | 1200×630 | LinkedIn and other link previews. Only this PNG is used. |
| `assets/profile.jpg` | Square, at least 600px | Hero and About portraits. |
| Featured image on a Project | About 1600×900 (16:9) | The image at the top of the project card and the project page. |

### Profile photo

Save the portrait as `assets/profile.jpg`. The theme uses that filename only. It appears as a rounded photo in the hero and a smaller one beside the About text. The alt text is already “Portrait of Hanshvee Aditya Patil”. If the file is missing, both places show the initials HP. There is no broken-image icon.

### Featured images

1. In wp-admin, open **Projects** and edit the project.
2. Set **Featured image**.
3. In the Media Library, add alt text for that image. If the alt text is empty, the theme uses the project title.

A project with no featured image shows a theme-colored banner and an icon on the card and at the top of its page. The banner is not a screenshot.

### Link preview

`assets/og-image.png` is optional. The `og:image` tag is added only when that file exists. Without it, the preview still has a title and description.

## Editing projects

Open **Projects** in wp-admin.

The home page lists these three projects, in this order:

1. EcoWatt AI — AI-Powered Energy Scheduling Platform
2. LLM Semantic Cache Engine
3. Distributed API Rate Limiter

- The excerpt is the small category label on the card. EcoWatt AI uses the MarinaHacks line.
- The main editor holds the longer description shown on the project’s own page.
- Project details (summary, tech stack, GitHub URL, live demo URL, metrics) are the box under the editor. The same values also appear in the Custom Fields panel.
- Leave Live demo URL empty when the content reference has no demo. EcoWatt AI is the only seeded project with a live demo.
- Menu order controls the home-page order.

The seed runs once and only creates those three projects. It will not recreate VeePortfolio or KabaddiStrive. On the first visit by an administrator, any existing posts with those slugs are moved to the trash.

## What is intentionally omitted

- No phone number.
- No student ID.
- A non-technical campus job from the private content reference is not published.
- WordPress, PHP, and Joomla are not listed as skills.
- Certification names are listed without verification links. The content reference did not include the AWS certification level, the HackerRank SQL level, or credential URLs.
- HackerRank and GeeksforGeeks profile URLs are not linked, because they were not in the content reference. LeetCode is linked.
- The theme does not claim any accessibility-compliance certification.

## Deploy to a host

1. Copy the theme folder to the host’s `wp-content/themes/hanshvee-portfolio`. Leave `source/` behind.
2. Include `assets/hanshvee-patil-resume.pdf` if the download button should work.
3. Activate the theme and log in to wp-admin once so the projects are created.
4. Set the site title, tagline, timezone, and permalinks (Post name), then save permalinks.
5. Leave Settings → Reading on “Your latest posts”, or set any static page. The home template still comes from `front-page.html`.
6. Add `assets/og-image.png` before sharing the LinkedIn URL, if you want an image in the preview.
7. Open the home page in a private window. Check the resume link, project links, theme toggle, and mobile menu.
8. Serve the site over HTTPS so preview URLs are secure.
9. Do not paste a phone number, student ID, or the content-reference file into a widget or page.
