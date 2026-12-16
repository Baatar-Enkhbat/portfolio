# Portfolio Site — PHP 8 · Tailwind CSS v4 · Vanilla JS (ES Modules) · data.json

Хөрвөх чадвартай, админ панелтай портфолио сайт. Database шаардлагагүй, бүх контент `data/data.json`-д хадгалагдана.
Бүх хэсэг **тус тусдаа component**-оор хуваагдсан.

## 👥 Админ ба хэрэглэгч (тусдаа)

| | Админ | Хэрэглэгч (会員) |
|---|---|---|
| Нэвтрэх | `/admin/login.php` | `/login.php` |
| Бүртгэл | Анх `/admin/login.php` нээхэд үүсгэнэ | `/register.php` (үнэгүй) |
| Хадгалагдах газар | `data/admins.json` | `data/users.json` |
| Эрх | Бүх контентыг засах | 📄 履歴書 татах · 🔒 会員限定 нийтлэл унших · 💬 сэтгэгдэл бичих |

- **履歴書** нь `data/private/` хавтсанд хадгалагдана. URL-аар шууд нээх боломжгүй, зөвхөн `download.php`-ээр татагдана.
  Нэвтрээгүй хүн 🔒 товч дарвал нэвтрэх хуудас руу шилжинэ. Нэвтэрсний дараа буцаж ирээд татаж авна.
- **Хэн 履歴書 татсан** (нэр, имэйл, компани, огноо) нь Админ → «履歴書DL履歴» хэсэгт харагдана.
- 会員限定-ийг Админ → プロフィール → «履歴書のダウンロードを会員限定にする» дээр асааж/унтраана.
- Блог нийтлэл бүрт «会員限定記事» checkbox байгаа. Нэвтрээгүй хүнд зөвхөн товч агуулга (概要) харагдана.

### Нууц код мартсан бол
- **Админ:** FTP-ээр `data/reset-admin.txt` (хоосон файл) үүсгээд `/admin/login.php` нээнэ → шинэ нууц код тохируулна. Файл автоматаар устна.
- **Хэрэглэгч:** Админ → 会員ユーザー → «仮パスワード発行» → гарч ирсэн түр нууц кодыг хэрэглэгчид дамжуулна.

### Шинэчлэх үед өгөгдөл устахгүй
Zip-д зөвхөн `data/data.example.json` ордог. Анх ажиллахад `data.json` автоматаар үүснэ.
Тиймээс шинэ хувилбарыг дээр нь хуулахад таны контент, хэрэглэгчид **устахгүй**.
(Хуучин хувилбарын `users.json` доторх админ автоматаар `admins.json` руу шилжинэ.)

| Технологи | Хувилбар |
|---|---|
| Tailwind CSS | **v4.3** (CSS-first тохиргоо, `tailwind.config.js` байхгүй) |
| PHP | **8.1+** (8.3 зөвлөнө) |
| PHPMailer | 7.x (`lib/PHPMailer`, composer шаардлагагүй) |
| JavaScript | ES Modules, build шаардлагагүй, framework байхгүй |
| Браузерын API | Popover API, View Transitions, `field-sizing`, IntersectionObserver |

---

## 📁 Бүтэц

```
index.php                ← зөвхөн section-уудыг дарааллаар нь дуудна
blog.php  post.php  login.php  register.php  account.php  logout.php  unsubscribe.php

components/
├─ layout/               ← хуудасны хүрээ
│  ├─ page-start.php       <head> + navbar + flash + <main>
│  ├─ page-end.php         </main> + footer
│  ├─ navbar.php           дээд цэс (mobile цэс = Popover API)
│  ├─ footer.php
│  ├─ auth-card.php        нэвтрэх/бүртгэлийн карт
│  ├─ flash.php  theme-script.php
├─ sections/             ← нүүр хуудасны хэсэг бүр
│  ├─ hero.php  about.php  skills.php  projects.php
│  ├─ experience.php  blog.php  contact.php
└─ ui/                   ← дахин ашиглагдах жижиг component-ууд
   ├─ project-card.php  post-card.php  skill-bar.php  stat-card.php  timeline-item.php
   ├─ section-heading.php  filter-bar.php  tag-list.php  social-links.php
   ├─ clock-calendar.php  code-window.php  status-badge.php  comment.php
   ├─ contact-form.php  subscribe-form.php
   └─ theme-toggle.php  resume-button.php  user-menu.php

assets/
├─ src/app.css           ← Tailwind v4 оролт (өнгө, фонт, @utility component-ууд)
├─ css/app.css           ← build хийгдсэн CSS (хост руу үүнийг хуулна)
└─ js/
   ├─ main.js            ← нийтийн хуудасны entry
   ├─ modules/           theme · navbar · reveal · typed · particles · clock · calendar · filters · forms · utils
   └─ admin/
      ├─ main.js         ← админы router
      ├─ core.js         API, toast, state, helper
      ├─ fields.js       схемээс форм үүсгэгч (field type бүр нэг функц)
      └─ views/          content · dashboard · community · system

admin/   login.php · logout.php · index.php (UI) · api.php · schema.php (форм + validation-ийн нэг схем)
api/     contact.php · subscribe.php
includes/ bootstrap.php (core + component()) · auth.php (админ/хэрэглэгч) · forms.php · icons.php · mailer.php
data/    data.example.json (анхны контент) · private/ (履歴書)
         ↳ ажиллах үед үүснэ: data.json · admins · users · downloads · messages · subscribers · comments · mail .json
uploads/ img/ · files/
```

---

## 🧩 Component хэрхэн ажилладаг вэ

```php
// дуудах
component('ui/project-card', ['project' => $p]);

// components/ui/project-card.php дотор
<h3><?= e($project['title']) ?></h3>
```
Props нь component дотор хувьсагч болж орно. Файл бүрийн толгойд ямар props авахыг `@var`-аар бичсэн.

### Нүүр хуудасны хэсгүүдийг харуулах/нуух, дарааллыг солих
**Админ → サイト設定 → トップページのセクション**: checkbox болон ↑↓. Код засах шаардлагагүй.

### Шинэ section нэмэх (жишээ: `testimonials`)
1. `components/sections/testimonials.php` файл үүсгэнэ (`$num` prop-ыг хүлээж авна).
2. `includes/bootstrap.php` доторх `SECTIONS` жагсаалтад `'testimonials' => 'お客様の声'` гэж нэмнэ.
3. Хэрэгтэй бол `admin/schema.php`-д өгөгдлийн схем нэмнэ. Ингэхэд админ форм автоматаар үүснэ.
4. `npm run build` ажиллуулна (шинэ Tailwind class ашигласан бол).

### Шинэ JS функц нэмэх
`assets/js/modules/xxx.js` дотор `export function initXxx() {}` бичээд `main.js`-ийн жагсаалтад нэмнэ.
Хэрэггүй функцийг устгахдаа `main.js`-ээс import-ыг нь хасахад л хангалттай.

### Админд шинэ field type нэмэх
`assets/js/admin/fields.js` доторх `RENDERERS`-д нэг функц нэмээд, `admin/schema.php` доторх `clean_field()`-д validation нэмнэ.

---

## 🎨 Дизайн (Tailwind v4)

Бүх тохиргоо `assets/src/app.css` дотор байна:
```css
@theme {
  --color-brand-400: #38bdf8;   /* үндсэн өнгө — эндээс солино */
  --font-sans: "Inter", "Noto Sans JP", system-ui, sans-serif;
}
@utility btn-primary { @apply btn bg-slate-900 ... }   /* дахин ашиглагдах class */
```
- Dark mode: `@custom-variant dark (&:where(.dark, .dark *));`
- v4 бичлэг: `bg-linear-to-r`, `size-10`, `px-4!` (important), `shadow-xs`, `outline-hidden`

```bash
npm install
npm run build    # assets/css/app.css үүсгэнэ
npm run watch    # хөгжүүлэлтийн үед
```

---

## 🚀 Shared host дээр байршуулах
1. Дараах зүйлсийг `public_html/` (эсвэл дэд хавтас) руу хуулна:
   `*.php  admin/ api/ components/ includes/ lib/ data/ uploads/ assets/css/ assets/js/ .htaccess`
   (`node_modules/`, `assets/src/`, `package*.json` хуулах шаардлагагүй.)
2. `data/` болон `uploads/` хавтсанд бичих эрх өгнө (755, болохгүй бол 775).
3. PHP 8.1+ сонгоно. `fileinfo` extension идэвхтэй байх ёстой.
4. `https://домэйн/admin/login.php` нээгээд **админ акаунт үүсгэнэ** (нууц код 10+ тэмдэгт).
   Админ хэсгийн дашбоард дээр улаан анхааруулга гарвал `data/` хавтасны бичих эрхийг засна.
5. Админ → メール設定 дээр SMTP мэдээллээ оруулаад «テスト送信» дарж шалгана.
   - Хостын мэйл: `mail.домэйн`, 465 SSL / 587 TLS
   - Gmail: `smtp.gmail.com`, 587 TLS, App Password
6. SSL идэвхжсэний дараа `.htaccess` доторх HTTPS redirect-ийн comment-ийг авна.
7. `https://домэйн/data/users.json` нээгээд **403** гарч байгааг заавал шалгана.

**Nginx** хост дээр `.htaccess` ажиллахгүй. Тэр тохиолдолд дараах тохиргоог нэмнэ:
```nginx
location ~ ^/(data|includes|lib|components)/ { deny all; }
location ~ ^/uploads/.*\.(php|phtml|phar)$ { deny all; }
```

## 🔒 Аюулгүй байдал
Админ/хэрэглэгчийн session тусдаа, CSRF token, `password_hash`, session fixation-аас хамгаалах, login 5 удаа алдвал 5 минут түгжих, honeypot, rate limit,
upload-ийн MIME шалгалт (jpg/png/webp/gif/pdf, 8MB), `uploads/` дотор PHP ажиллуулахыг хориглосон, бүх гаралтыг escape хийнэ.

## 💻 Локал дээр турших
```bash
php -S localhost:8000
```
(Анхаар: `php -S` нь `.htaccess` уншихгүй.)
