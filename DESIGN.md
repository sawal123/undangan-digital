# DESIGN.md — Design Direction & Specification (Wayae Nikah)

> **Anti-Slop Pairing:** File ini adalah sumber arah desain (*direction & soul*) sesuai standar [anti-slop](https://github.com/miqdadbadjuber/anti-slop). `antislop.md` bertindak sebagai filter kualitas (menolak klise generik AI), sedangkan `DESIGN.md` memberikan identitas visual, kepribadian, palet, tipografi, dan dial liveliness agar undangan digital terasa hidup, berkelas, dan spesifik.

---

## 1. Dials (Liveliness Toolkit)

Sesuai aturan **Part 3 Liveliness Toolkit** dan **R-37** dari anti-slop:

```text
Dial: ENERGY 2 / RHYTHM 2 / MOTION 2
```

- **ENERGY 2 (Balanced & Welcoming):** Anggun, hangat, dan intim. Menolak estetika hambar tanpa rasa (*sterile doc*), namun tidak berlebihan seperti website agensi eksperimental yang membingungkan tamu.
- **RHYTHM 2 (Varied & Narrative):** Alur antar-seksi mengalir dinamis mengikuti narasi undangan (Cover $\rightarrow$ Salam/Kutipan $\rightarrow$ Mempelai $\rightarrow$ Waktu & Lokasi $\rightarrow$ Love Story $\rightarrow$ Galeri $\rightarrow$ RSVP $\rightarrow$ Amplop Digital $\rightarrow$ Doa/Penutup). Menolak pola pengulangan AI yang seragam (*centered heading + identical card grid*).
- **MOTION 2 (Meaningful Transitions):** Transisi buka amplop/undangan yang halus, transisi scroll reveal yang lembut untuk detail acara, micro-interaction pada tombol (salin rekening, RSVP, audio toggle). Menolak animasi liar yang mengalihkan perhatian dari informasi penting.

---

## 2. Identity & Context

- **Produk:** Undangan Digital Wayae Nikah (Web-based Wedding & Event Invitation).
- **Target Audiens:** Tamu undangan dari berbagai kalangan (keluarga besar, kerabat senior, teman sebaya, hingga kolega profesional).
- **Prinsip Utama:**
  - *Mobile-First & Touch-Friendly:* Mayoritas dibuka melalui ponsel/pesan WhatsApp.
  - *Clarity Over Gimmick:* Informasi krusial (hari, tanggal, jam, lokasi, tombol peta) harus langsung terbaca tanpa halangan.
  - *Kesan Personal & Hangat:* Bukan sekadar template brosur digital, melainkan representasi rasa hormat pengundang kepada tamu.

---

## 3. Personality & Voice

- **Tone:** Hangat, sakral, bersahaja, tulus, dan ramah (*warm, refined, respectful*).
- **Anti-slop Copy Guard:**
  - Menolak frasa basa-basi AI generik seperti: *"Unlock the magic of our love"*, *"Embark on a journey"*, *"In an ever-evolving world"*.
  - Menggunakan kalimat pembuka dan doa yang tulus, sopan, dan berakar pada tradisi/nilai personal tuan rumah.
  - Menolak testimoni atau data fiktif (R-17, R-18, R-38).

---

## 4. Palette & Visual Tokens

Menolak palet klise default AI (*harsh purple-to-blue gradients, neon glows, radial background orbs, dan excessive glassmorphism*). Menggunakan palet bernuansa *Modern Warm Editorial*:

| Token | Nama / Peran | Hex Code | Penggunaan |
|---|---|---|---|
| `--color-surface-bg` | Warm Alabaster / Ivory | `#FBF9F5` | Latar belakang utama, nyaman di mata tamu |
| `--color-surface-card` | Soft Linen White | `#FFFFFF` | Latar kartu / kontainer informasi |
| `--color-surface-alt` | Muted Sand / Warm Beige | `#F2EDE4` | Pemisah seksi sekunder & aksen kontras lembut |
| `--color-ink-primary` | Charcoal Onyx | `#232321` | Teks utama, nama acara, tanggal penting (kontras WCAG AAA) |
| `--color-ink-secondary` | Muted Warm Grey | `#5A5955` | Teks pendukung, deskripsi, ayat, detail jam |
| `--color-border` | Subtle Sandstone | `#E6DFD5` | Border halus, garis pembatas seksi |
| `--color-accent` | Antique Champagne Gold | `#A37D4E` | **Satu aksen terukur (deliberate accent)**: ornamen, highlight tanggal, tombol CTA aktif |
| `--color-accent-subtle` | Pale Gold Tint | `#FAF4EB` | Latar badge tanggal / highlight box |

> **Aturan Aksentuasi (R-01 & Part 3):** Warna emas antik (`#A37D4E`) hanya dipakai pada titik fokus penting (tombol buka undangan, tanggal acara, ikon penunjuk arah). Jangan disebar sembarangan ke semua teks atau border.

---

## 5. Typography

Kombinasi klasik-modern berkarakter (*Editorial Elegance*):

- **Display / Heading (Serif Anggun):**
  - Rekomendasi: `Playfair Display`, `Cormorant Garamond`, atau `Cinzel`.
  - Penggunaan: Nama kedua mempelai, inisial monogram, judul seksi utama.
  - Karakter: Memberi nuansa romantis, sakral, dan tidak kaku.
- **Body & Information (Sans Bersih & Ergonomis):**
  - Rekomendasi: `Plus Jakarta Sans`, `Inter`, atau `Outfit`.
  - Penggunaan: Tanggal, jam, alamat, teks isi, formulir RSVP, rincian rekening.
  - Karakter: Sangat mudah dibaca di layar smartphone resolusi rendah hingga tinggi.

---

## 6. Layout & Composition Structure

Struktur narasi undangan yang mengalir tanpa pola berulang AI (*non-monotonous rhythm*):

1. **Cover / Hero Gate:**
   - Sambutan personal kepada nama tamu (`Kepada Yth. Bapak/Ibu/Saudara/i: [Nama Tamu]`).
   - Foto latar atau ilustrasi monogram yang tenang.
   - Tombol utama: *"Buka Undangan"* yang memicu pemutaran background audio (dengan consent pengguna) dan membuka konten utama.
2. **Kutipan Pembuka / Ayat Suci:**
   - Layout berpusat dengan ruang negatif (*whitespace as structure*).
3. **Profil Mempelai / Tuan Rumah:**
   - Komposisi foto asimetris atau editorial frame (bukan kartu bento kaku).
   - Nama lengkap, nama orang tua, dan tautan sosial/profil jika relevan.
4. **Agenda & Detail Acara (Akad / Pemberkatan & Resepsi):**
   - Waktu, tempat, dan countdown timer.
   - Tombol aksi nyata: *"Tambahkan ke Kalender (Google/iCal)"* dan *"Petunjuk Arah (Google Maps)"*.
5. **Galeri Momen / Foto:**
   - Grid masonry atau slider anggun dengan variasi rasio aspek vertikal & horizontal.
   - Tanpa efek overlay filter ungu/pelangi.
6. **RSVP & Konfirmasi Kehadiran:**
   - Formulir sederhana: Nama, status kehadiran (Hadir/Tidak Hadir), jumlah orang, ucapan/doa.
   - Pesan feedback sukses yang jelas tanpa alert pop-up mengganggu.
7. **Amplop Digital / Tanda Kasih:**
   - Nomor rekening / QRIS dengan tombol *"Salin Nomor Rekening"* (memberikan feedback visual langsung *"Tersalin!"*).
   - Opsi konfirmasi kirim kado fisik ke alamat pengundang.
8. **Penutup & Ucapan Terima Kasih:**
   - Doa restu dan nama keluarga besar yang mengundang.

---

## 7. Functional Patterns (Real Actions)

Sesuai aturan anti-slop, semua interaksi antarmuka harus memiliki tujuan fungsional:

- **Audio Controller:** Tombol mengambang (*floating pill*) yang jelas statusnya: Play / Pause, dapat dihentikan kapan saja oleh tamu.
- **Copy-to-Clipboard:** Feedback instan saat menyalin nomor rekening (tooltip atau perubahan teks tombol menjadi *"Tersalin ✓"* selama 2 detik).
- **Map Direct Navigation:** Tautan langsung membuka aplikasi Google Maps native atau URL browser resmi.
- **Add to Calendar:** Menghasilkan link format `.ics` atau link direct Google Calendar.

---

## 8. Anti-Slop Delivery Gate Checklist

Sebelum undangan dipublikasikan atau dikirim ke pengguna, jalankan verifikasi ini:

- [ ] **Tidak ada gradien default AI** (bebas dari blue-to-purple / purple-to-pink gradient fades).
- [ ] **Tidak ada pill badge dekoratif mengambang** tanpa arti di atas nama mempelai.
- [ ] **Tidak ada bento grid template seragam**; layout memiliki variasi ritme yang sesuai narasi.
- [ ] **Kontras warna teks memenuhi standar aksesibilitas WCAG AA/AAA** pada seluruh layar.
- [ ] **Touch target tombol minimal 44x44px** pada tampilan smartphone.
- [ ] **Semua data dan nama adalah konten nyata** (bukan placeholder *Lorem Ipsum* atau nama fiktif).
- [ ] **Audio tidak diputar paksa secara mengejutkan** tanpa interaksi klik dari tamu (menghormati browser autoplay policy dan privasi pengguna).
