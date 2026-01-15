# TODO: Player Card & Deck Management System

Fitur ini mencakup bagaimana pemain mengelola koleksi kartu mereka dan menyusun strategi Deck sebelum bertarung.

## 1. Database & Relation Setup
- [ ] Buat migration `deck_cards` (tabel pivot antara `users`, `cards`, dan `pets`).
- [ ] Tambahkan relasi `Many-to-Many` antara `User` dan `Card`.
- [ ] Implementasikan logic `UserCard` untuk menyimpan kartu yang telah didapatkan oleh pemain.

## 2. Card Collection View
- [ ] Buat halaman "My Collection" untuk menampilkan semua kartu yang dimiliki pemain.
- [ ] Tambahkan filter berdasarkan:
    - [ ] [cite_start]**Attack Type:** Slash, Piercing, Magic, Blunt[cite: 2].
    - [ ] [cite_start]**AP Cost:** Kartu 1 AP atau 2 AP[cite: 13, 14].
    - [ ] [cite_start]**Function:** Attack, Shield, atau Heal[cite: 15, 19, 20].

## 3. Deck Building Logic (The Rule of 12)
- [ ] Buat fitur "Edit Deck" dengan validasi ketat:
    - [ ] [cite_start]**Total Cards:** Harus tepat 12 kartu.
    - [ ] [cite_start]**Pet Selection:** Pemain harus memilih 2 Pet untuk satu Deck[cite: 1].
    - [ ] [cite_start]**Constraint:** Mencegah penyimpanan deck jika kartu kurang atau lebih dari 12.
- [ ] [cite_start]Integrasikan sistem "Save Deck" ke database yang akan dipanggil saat Matchmaking[cite: 4].

## 4. Preview & Strategy Info
- [ ] [cite_start]Tampilkan informasi **Weakness Type** di UI Deck Builder (Slash -> Piercing -> Magic -> Blunt -> Slash) sebagai panduan pemain[cite: 3].
- [ ] [cite_start]Tambahkan visualisasi status HP dasar dari 2 Pet yang dipilih di dalam Deck[cite: 2].
- [ ] [cite_start]Berikan indikasi pada kartu mana yang merupakan "Main Action" (2 AP) dan "Bonus Action" (1 AP)[cite: 13, 14].

## 5. UI/UX Enhancements
- [ ] Implementasikan Drag-and-Drop untuk memindahkan kartu dari koleksi ke Deck (opsional/Livewire).
- [ ] Buat notifikasi jika Deck belum memenuhi syarat 12 kartu namun pemain mencoba melakukan Matchmaking.
