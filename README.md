# LTJ Construction – Website

Bilingual (English / தமிழ்) website for LTJ Construction, Trichy.
Plain HTML, CSS and JavaScript, with a small PHP + MySQL backend (XAMPP) for enquiries and the admin panel.

## Run locally
1. Start **Apache** and **MySQL** in XAMPP.
2. Open **http://localhost/** (Home) or **http://localhost/about-us**
3. Admin: click the lock icon (header), or open **http://localhost/admin-login** or **http://localhost/admin/**
   Login = `ADMIN_USERNAME` / `ADMIN_PASSWORD` in `.env` (until changed in Admin → Account & Security).

## Clean URLs
| Clean Root URL | Subdirectory URL | Destination File |
|---|---|---|
| `http://localhost/` | `http://localhost/Shyamproject/` | `index.html` (Home) |
| `http://localhost/about-us` | `http://localhost/Shyamproject/about-us` | `about.html` |
| `http://localhost/services` | `http://localhost/Shyamproject/services` | `services.html` |
| `http://localhost/projects` | `http://localhost/Shyamproject/projects` | `projects.html` |
| `http://localhost/cost-calculator` | `http://localhost/Shyamproject/cost-calculator` | `cost-calculator.html` |
| `http://localhost/contact` | `http://localhost/Shyamproject/contact` | `contact.html` |
| `http://localhost/admin-login` | `http://localhost/Shyamproject/admin-login` | `admin/` (CMS Control Panel) |

Both root-level (`http://localhost/about-us`) and folder-level (`http://localhost/Shyamproject/about-us`) are supported out-of-the-box. When deployed to a live domain (e.g. `https://www.ltjconstruction.com/about-us`), the same clean URL structure works identically.
After changing CSS/JS, bump the `?v=` number in the `<script>`/`<link>` tags so browsers load the new files.

Database tables are created automatically on first request (`database/schema.sql`, all prefixed `ltj_`).

## Folder structure
| Path | Purpose |
|---|---|
| `*.html` | Pages: home, about, services, projects, cost calculator, contact, 404 |
| `css/style.css` | Website styles (colour tokens at the top) |
| `css/admin.css` | Admin panel styles |
| `js/config.js` | **Company details, social links, calculator rates** |
| `js/i18n.js` | **All English + Tamil text** (one key per string) |
| `js/data.js` | Services, sample projects, house designs, process steps, FAQs, testimonials |
| `js/main.js` | Shared header/footer, language switch, call button, scroll animation |
| `js/components.js` | Renders cards, project gallery/modal, filters, FAQ, timeline |
| `js/enquiry-form.js` | Enquiry form (validation, submit) |
| `js/calculator.js` | Cost calculator |
| `backend/api/` | `enquiry.php` (save enquiry), `public.php` (data for the site) |
| `admin/` | Admin panel / CMS |
| `backend/content.php` | CMS content types and validation |
| `uploads/` | Photos uploaded from Admin (`projects/`, `content/`) |

## Content management (Admin)
| Admin menu | What you can edit |
|---|---|
| Dashboard | Enquiry stats, pipeline, latest enquiries, quick actions, go-live checklist |
| Enquiries | Search, filter by stage (New → Contacted → Site visit → Quotation → Won/Lost/Closed), detail page with call/email buttons and internal notes, CSV export (opens in Excel with Tamil) |
| Projects | Portfolio projects with photos, status, area, floors (English + Tamil) |
| Content | Services, Process Steps, FAQs, Testimonials – add, edit, reorder, hide, delete, upload images |
| Text | Every heading, paragraph, button and form message on the site, in English and Tamil |
| Media Library | Upload, browse, copy path, delete photos |
| Page Images | Banner photo for each page |
| SEO | Google title + description per page, with live preview |
| Account & Security | Change admin password (stored hashed) |
| Rates | Cost-calculator rates and breakdown |
| Company | Phone, email, address, map, hours, social links |

Each Content section uses the built-in content from `js/data.js` until you click **Import current website …** (copies it into the database for editing) or add items. **Remove all** reverts to the built-in content.
New content types are added by defining fields in `CMS_COLLECTIONS` in `backend/content.php`.

## Common edits
- **Change text / translations:** Admin → Text (or edit `js/i18n.js` to change the built-in defaults).
- **Contact details:** Admin → Company (or `js/config.js`). Also update the JSON-LD block in `index.html`.
- **Calculator rates:** Admin → Rates (or `js/config.js`).
- **Real projects:** Admin → Projects → Add. Once one project exists, the sample projects disappear.
- **Testimonials:** Admin → Content → Testimonials. Genuine reviews only.
- **About page history / founder / experience:** Admin → Text → section "About page".

## Before going live
- [ ] Confirm phone and email (currently from `.env`; `config.js` + `index.html` JSON-LD).
- [ ] Add the full business address and exact map location.
- [ ] Replace sample images (Unsplash stock) with real LTJ photographs.
- [ ] Set the real domain in canonical/OG tags, `sitemap.xml` and `robots.txt` (currently `www.ltjconstruction.com`).
- [ ] Change `ADMIN_PASSWORD` to a strong value, ideally a hash:
      `php -r "echo password_hash('new-password', PASSWORD_DEFAULT);"`
- [ ] Set `APP_DEBUG=false` and use HTTPS.
- [ ] If not hosted under `/Shyamproject/`, update `ErrorDocument` in `.htaccess` and `<base>` in `404.html`.

## Security notes
- `.env`, `database/`, `backend/` (except `backend/api/`) and `admin/partials/` are blocked by `.htaccess`.
- Admin uses server-side sessions, CSRF tokens and per-IP login throttling (5 failures / 15 min).
- Uploads are type-checked (JPG/PNG/WebP, 5 MB) and PHP execution is disabled in `uploads/`.
