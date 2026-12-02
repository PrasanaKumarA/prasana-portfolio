# Administrator User Guide

## Accessing the Admin Panel

- Local URL: `http://127.0.0.1:8000/admin`
- Production URL: `https://yourdomain.com/admin`

Sign in with your bootstrapped username or email and password. Sessions automatically regenerate IDs on sign-in and expire after `SESSION_LIFETIME` seconds of session age.

## Dashboard Overview

The `/admin` dashboard displays:
- Live counts for Projects, Skills, Experience records, Total Messages, Unread Messages, and Certifications.
- Quick Action shortcuts to create new content or upload a resume.
- Latest contact messages and unread indicator.
- Recent administrative audit log events.

## Managing Content Modules

Every list module supports **search**, **category/status filtering**, **column sorting**, **pagination**, **edit**, and **CSRF-protected delete with confirmation prompts**:

1. **Profile (`/admin/profile`):** Update full name, headline, short/full bio, email, location, availability badge, and upload/remove profile photo (`.jpg`, `.png`, `.webp`, max 5 MB).
2. **About (`/admin/about`):** Manage the four About cards (Education Background, Technical Interests, Fellowship Journey, Career Objectives) and main introduction.
3. **Skills & Categories (`/admin/skills`, `/admin/skill-categories`):** Organize skills into categories, set display order, mark featured hero skills, and toggle visibility. Categories containing skills cannot be deleted until skills are moved or removed.
4. **Experience (`/admin/experience`):** Manage chronological roles, start/end dates, ongoing status, summary, and line-separated responsibilities.
5. **Projects & Categories (`/admin/projects`, `/admin/project-categories`):** Create/edit projects with slugs, tech tags, thumbnails, multiple gallery images, GitHub/Live URLs, status (`completed`, `in_progress`, `planned`, `archived`), featured flag, and display order.
6. **Education (`/admin/education`):** Maintain degree/qualification details, institution, location, years, and percentage/GPA.
7. **Certifications (`/admin/certifications`):** Add verified certifications with credential IDs, verification URLs, expiry controls, and image/PDF upload.
8. **Social Links (`/admin/social-links`):** Manage GitHub, LinkedIn, YouTube, Email (`mailto:`), and other ordered links.
9. **Resume PDF (`/admin/resume`):** Upload or replace your PDF resume (strictly validated `.pdf` + `%PDF-` header, max 5 MB). Once published, the **Download Resume** button becomes active on the homepage.
10. **Contact Messages (`/admin/messages`):** Filter by Read/Unread status, search by sender/subject, inspect full message details, toggle read/unread status, and delete spam or old inquiries.
11. **SEO Settings (`/admin/seo`):** Configure `<title>`, meta description, keywords, Open Graph metadata, canonical base URL, and search indexing (`robots.txt` + `<meta name="robots">`).
12. **Website Settings (`/admin/settings`):** Configure brand name, tagline, footer text, default light/dark theme, contact form toggle, and Certifications section visibility.
13. **Account Settings (`/admin/account`):** Update administrator name/username/email or change password (requires current password and strong new password).
