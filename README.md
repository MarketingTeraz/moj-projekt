# MarketingTeraz — Landing Page

Gotowy landing page agencji marketingowej **MarketingTeraz** odtworzony na podstawie projektów graficznych. Kod jest lekki, responsywny i przygotowany do wgrania na WordPressa.

## Struktura projektu

```
moj-projekt/
├── index.html              # Strona główna (Hero + Usługi + Case Studies + CTA)
├── case-study.html         # Podstrona case study (Sklep z akcesoriami premium)
├── assets/
│   ├── css/style.css       # Wszystkie style
│   ├── js/main.js          # Menu mobilne + animacje on-scroll
│   └── images/
│       ├── logo.svg        # Pełne logo z napisem
│       └── logo-icon.svg   # Sam "dymek" (favicon)
└── wordpress/
    └── page-landing.php    # Szablon strony dla WordPressa
```

## Jak wdrożyć na stronę klienta (WordPress)

Masz **trzy opcje**, w zależności od tego, jak chcesz wdrożyć landing.

---

### Opcja 1 — Najprostsza: wklej do strony przez "Własny HTML" (Gutenberg/Elementor)

1. W WordPressie wejdź w **Strony → Dodaj nową**.
2. W edytorze Gutenberg dodaj blok **Własny HTML** (Custom HTML) i wklej zawartość `index.html` (bez tagów `<html>`, `<head>`, `<body>` — tylko zawartość `<body>`).
3. Pliki `assets/css/style.css` i `assets/js/main.js` wgraj na serwer przez FTP (np. do `/wp-content/uploads/marketingteraz/assets/...`).
4. W motywie (lub przez wtyczkę **Insert Headers and Footers**) dodaj w `<head>`:

```html
<link rel="stylesheet" href="/wp-content/uploads/marketingteraz/assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Caveat:wght@500;600;700&display=swap" rel="stylesheet">
```

i przed `</body>`:

```html
<script src="/wp-content/uploads/marketingteraz/assets/js/main.js"></script>
```

> Zadbaj, żeby ścieżki do obrazków w HTML (`assets/images/...`) zastąpić poprawnym URL-em, np. `/wp-content/uploads/marketingteraz/assets/images/logo.svg`.

---

### Opcja 2 — Zalecana: szablon strony WordPress (`page-landing.php`)

1. Wgraj folder `assets/` do aktywnego motywu: `wp-content/themes/twoj-motyw/assets/`.
2. Wgraj plik `wordpress/page-landing.php` do katalogu motywu: `wp-content/themes/twoj-motyw/page-landing.php`.
3. W WordPressie utwórz nową stronę (**Strony → Dodaj nową**).
4. W prawej kolumnie, w sekcji **Atrybuty strony → Szablon**, wybierz **MarketingTeraz — Landing**.
5. Zapisz i opublikuj. Strona użyje szablonu bezpośrednio — treść edytora nie jest wymagana.
6. (Opcjonalnie) Ustaw stronę jako **stronę główną**: **Ustawienia → Czytanie → Strona startowa** → wybierz utworzoną stronę.

> Szablon sam wczyta CSS/JS **tylko** na tej podstronie, więc nie wpływa na wydajność reszty serwisu.

---

### Opcja 3 — Landing jako statyczna strona (bez WordPressa)

Wystarczy wgrać całą zawartość folderu (`index.html`, `case-study.html`, `assets/`) na hosting (FTP) — działa od razu, bez instalacji.

---

## Dostosowanie

- **Kolory marki** — zmień w `assets/css/style.css` w sekcji `:root`:
  ```css
  --brand-blue:  #1E8BE8;
  --brand-green: #22C55E;
  --navy:        #0B1D3A;
  ```
- **Logo** — podmień `assets/images/logo.svg` lub wstaw PNG (zachowaj proporcje ~3:1).
- **Zdjęcie w hero** — w `index.html` sekcja `.hero-photo` zawiera tymczasową ilustrację SVG. Zastąp ją tagiem:
  ```html
  <img src="assets/images/hero.jpg" alt="Marketing specialist">
  ```
- **Formularz kontaktowy** — przyciski CTA prowadzą obecnie do `mailto:`. Aby dodać formularz, użyj wtyczki np. Contact Form 7 lub WPForms i osadź shortcode w miejscu sekcji `#kontakt`.
- **Teksty, case studies** — wszystkie treści są w czystym HTML (sekcje oznaczone komentarzami `<!-- USŁUGI -->`, `<!-- CASE STUDIES -->` itd.) — łatwe do edycji.

## Wymagania / zgodność

- Czyste HTML + CSS + minimalny JS (bez bibliotek zewnętrznych).
- Responsywny design (desktop / tablet / mobile).
- Zgodny z WordPressem 5.0+ (szablon `page-landing.php`).
- Czcionki z Google Fonts: **Inter** (treść) i **Caveat** (ręczny akcent).
- Ikony w SVG inline — zero zależności od ikon.

## Branża i kolory

Marka MarketingTeraz używa dwóch kolorów akcentowych:

| Element             | Kolor     |
|---------------------|-----------|
| Primary (niebieski) | `#1E8BE8` |
| Accent (zielony)    | `#22C55E` |
| Navy (nagłówki)     | `#0B1D3A` |
| Tło sekcji          | `#F3F7FC` |

## Licencja

Kod stworzony na potrzeby projektu MarketingTeraz. Czcionki Google Fonts (OFL).
