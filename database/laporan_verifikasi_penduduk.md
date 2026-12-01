# Laporan Verifikasi Data Penduduk Dusun Weli

Dibuat otomatis dari `buku_data_penduduk_dusun_weli.md`. Data `NULL` berarti belum tercatat atau tidak valid dan **tidak boleh dikarang**.

## Ringkasan

| Keterangan | Jumlah |
| --- | --- |
| Rumah tangga / blok KK | 135 |
| Total baris penduduk | 446 |
| NIK 16 digit terisi | 355 |
| NIK NULL | 91 |
| No. KK valid terisi | 239 |
| No. KK NULL | 207 |
| Tanggal lahir lengkap | 357 |
| Tanggal lahir NULL | 89 |
| Jenis kelamin NULL | 15 |
| Nama placeholder | 34 |
| Nama tidak terbaca | 24 |
| Akun kepala keluarga dibuat | 116 |
| Kepala keluarga tanpa akun | 19 |

## Kepala Keluarga Tanpa Akun

| Bagian | No. KK | Nama | NIK sumber | Alasan |
| --- | --- | --- | --- | --- |
| I | 20 | Sudirman Tote | - | NIK tidak valid/kosong. |
| I | 34 | Theresia Lus | - | NIK tidak valid/kosong. |
| I | 52 | Marselus Oping | - | NIK tidak valid/kosong. |
| I | 60 | Rosalia Emin | 531902410758002... | NIK tidak valid/kosong. |
| I | 69 | Hendrikus Harelin | 531902010765002... | NIK tidak valid/kosong. |
| I | 71 | Fransiskus Gunadi | 531902020596000... | NIK tidak valid/kosong. |
| I | 78 | Godianus Felorin | 53190224909910003 | NIK tidak valid/kosong. |
| I | 80 | Stanislaus Jehadu | 531902130375... | NIK tidak valid/kosong. |
| I | 81 | Fransiskus Pahu | 531902030764000... | NIK tidak valid/kosong. |
| I | 89 | Bernadus Barus | 5319020107580019 | NIK ganda dan dikosongkan. |
| I | 92 | Heribertus Janto | - | NIK tidak valid/kosong. |
| I | 93 | Siprianus Jeandri | - | NIK tidak valid/kosong. |
| I | 95 | Adrianus Saswo | - | NIK tidak valid/kosong. |
| II | 11 | Leonardus Candra | - | NIK tidak valid/kosong. |
| II | 18 | Albertus Jelahu | - | NIK tidak valid/kosong. |
| II | 29 | Petrus [tidak terbaca] | - | NIK tidak valid/kosong. |
| II | 37 | Justina Nanat | - | NIK tidak valid/kosong. |
| II | 38 | Herman Jen | - | NIK tidak valid/kosong. |
| II | 40 | Ronal Wado | - | NIK tidak valid/kosong. |

## Warga Tanpa NIK Valid

| Bagian | No. KK | Nama | NIK sumber | Catatan |
| --- | --- | --- | --- | --- |
| I | 5 | Istri | - | Sumber: Bagian I No. 5, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 5 | Anak | - | Sumber: Bagian I No. 5, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 5 | Anak | - | Sumber: Bagian I No. 5, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 11 | Saputra [tidak terbaca] | - | Sumber: Bagian I No. 11, anggota ke-4. NIK tidak tercatat. No. KK sumber tidak valid: "53190826...". TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 12 / 12A | Juliana Goreti | 531902571600001 | Sumber: Bagian I No. 12 / 12A, anggota ke-3. NIK sumber tidak valid: "531902571600001". No. KK sumber tidak valid: "531902310708...". |
| I | 14 | Rila Diana Dian | - | Sumber: Bagian I No. 14, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 19 | Tresia Pin | 53190244024930002 | Sumber: Bagian I No. 19, anggota ke-2. NIK sumber tidak valid: "53190244024930002". No. KK tidak tercatat. |
| I | 20 | Sudirman Tote | - | Sumber: Bagian I No. 20, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 27 | Nehes Marclika (Anak) | - | Sumber: Bagian I No. 27, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Weli". Jenis kelamin sumber tidak valid: "-". |
| I | 34 | Theresia Lus | - | Sumber: Bagian I No. 34, anggota ke-1. NIK tidak tercatat. |
| I | 34 | [Tidak terbaca] | - | Sumber: Bagian I No. 34, anggota ke-2. NIK tidak tercatat. Nama tidak terbaca pada sumber; perlu verifikasi. |
| I | 36 | Santriana Karaila | - | Sumber: Bagian I No. 36, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 36 | Nesti Yunita Danut | - | Sumber: Bagian I No. 36, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 36 | Regina [tidak terbaca] | - | Sumber: Bagian I No. 36, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 38 | Istri | - | Sumber: Bagian I No. 38, anggota ke-2. NIK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 39 | Anak | - | Sumber: Bagian I No. 39, anggota ke-6. NIK tidak tercatat. No. KK tidak tercatat. TTL hanya tahun: "Weli, 2025". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 40 | El[tidak terbaca] | - | Sumber: Bagian I No. 40, anggota ke-4. NIK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 44 | Anak | - | Sumber: Bagian I No. 44, anggota ke-6. NIK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 52 | Marselus Oping | - | Sumber: Bagian I No. 52, anggota ke-1. NIK tidak tercatat. TTL tidak tercatat. |
| I | 54 | Monika Juit | - | Sumber: Bagian I No. 54, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Weli". |
| I | 57 | Istri | - | Sumber: Bagian I No. 57, anggota ke-2. NIK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 57 | Anak | - | Sumber: Bagian I No. 57, anggota ke-3. NIK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 60 | Rosalia Emin | 531902410758002... | Sumber: Bagian I No. 60, anggota ke-1. NIK sumber tidak valid: "531902410758002...". |
| I | 62 | Istri | - | Sumber: Bagian I No. 62, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 62 | Anak | - | Sumber: Bagian I No. 62, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 62 | Anak | - | Sumber: Bagian I No. 62, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 64 | Istri | - | Sumber: Bagian I No. 64, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 64 | Anak | - | Sumber: Bagian I No. 64, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 65 | Sisilia [tidak terbaca] | - | Sumber: Bagian I No. 65, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 67 | Inviola D. Cahaya | 53190213... | Sumber: Bagian I No. 67, anggota ke-5. NIK sumber tidak valid: "53190213...". No. KK sumber ganda dengan Bagian I No. 23 (Fransiskus Purnama); No. KK dikosongkan agar tidak menebak. |
| I | 69 | Hendrikus Harelin | 531902010765002... | Sumber: Bagian I No. 69, anggota ke-1. NIK sumber tidak valid: "531902010765002...". No. KK sumber tidak valid: "531902310708...". TTL ganda/tidak jelas: "Colol, 10-07-1970 / Weli, 01-07-1965". |
| I | 71 | Fransiskus Gunadi | 531902020596000... | Sumber: Bagian I No. 71, anggota ke-1. NIK sumber tidak valid: "531902020596000...". No. KK sumber tidak valid: "531908180200...". |
| I | 71 | Istri | - | Sumber: Bagian I No. 71, anggota ke-2. NIK tidak tercatat. No. KK sumber tidak valid: "531908180200...". TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 72 | Bernadus G. Pratama (Anak) | - | Sumber: Bagian I No. 72, anggota ke-4. NIK tidak tercatat. |
| I | 72 | Biata K. [tidak terbaca] | - | Sumber: Bagian I No. 72, anggota ke-5. NIK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 78 | Godianus Felorin | 53190224909910003 | Sumber: Bagian I No. 78, anggota ke-1. NIK sumber tidak valid: "53190224909910003". No. KK tidak tercatat. |
| I | 78 | Maria R. Ayu | 531902490599000... | Sumber: Bagian I No. 78, anggota ke-2. NIK sumber tidak valid: "531902490599000...". No. KK tidak tercatat. |
| I | 78 | Epr[tidak terbaca] | - | Sumber: Bagian I No. 78, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 79 | Eelita Nina | 531902490586... | Sumber: Bagian I No. 79, anggota ke-2. NIK sumber tidak valid: "531902490586...". |
| I | 80 | Stanislaus Jehadu | 531902130375... | Sumber: Bagian I No. 80, anggota ke-1. NIK sumber tidak valid: "531902130375...". |
| I | 80 | Wiliam A. Tindale | - | Sumber: Bagian I No. 80, anggota ke-6. NIK tidak tercatat. |
| I | 81 | Fransiskus Pahu | 531902030764000... | Sumber: Bagian I No. 81, anggota ke-1. NIK sumber tidak valid: "531902030764000...". No. KK tidak tercatat. |
| I | 82 | Istri | - | Sumber: Bagian I No. 82, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 84 | Santri Nonsi (Istri) | 5319027003710001 | Sumber: Bagian I No. 84, anggota ke-2. NIK ganda dengan Kornelis Jadur; NIK dikosongkan agar unik. No. KK tidak tercatat. |
| I | 84 | Anak | - | Sumber: Bagian I No. 84, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 87 | Rensiana Lubur | 53190614106860002 | Sumber: Bagian I No. 87, anggota ke-2. NIK sumber tidak valid: "53190614106860002". |
| I | 87 | Mariana Edwin Mitan | - | Sumber: Bagian I No. 87, anggota ke-4. NIK tidak tercatat. TTL tidak tercatat. |
| I | 89 | Bernadus Barus | 5319020107580019 | Sumber: Bagian I No. 89, anggota ke-1. NIK ganda dengan Bernadus Badus; NIK dikosongkan agar unik. No. KK tidak tercatat. |
| I | 91 | Ayen Abut | - | Sumber: Bagian I No. 91, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 92 | Heribertus Janto | - | Sumber: Bagian I No. 92, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 92 | Istri | - | Sumber: Bagian I No. 92, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 92 | Anak | - | Sumber: Bagian I No. 92, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 93 | Siprianus Jeandri | - | Sumber: Bagian I No. 93, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 93 | Istri | - | Sumber: Bagian I No. 93, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 93 | Anak | - | Sumber: Bagian I No. 93, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 93 | Anak | - | Sumber: Bagian I No. 93, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Adrianus Saswo | - | Sumber: Bagian I No. 95, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 95 | Istri | - | Sumber: Bagian I No. 95, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-5. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-6. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 6 | Alda Sadur | - | Sumber: Bagian II No. 6, anggota ke-5. NIK tidak tercatat. TTL tanpa tanggal lengkap: "Jawa". |
| II | 7 / 8 *(Doubel)* | Erna Dauel | 531902570883000... | Sumber: Bagian II No. 7 / 8 *(Doubel)*, anggota ke-2. NIK sumber tidak valid: "531902570883000...". |
| II | 9 | Johanes Jefi | - | Sumber: Bagian II No. 9, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Pos". |
| II | 11 | Leonardus Candra | - | Sumber: Bagian II No. 11, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Jawa". |
| II | 11 | [Tidak terbaca] | - | Sumber: Bagian II No. 11, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Pos". Nama tidak terbaca pada sumber; perlu verifikasi. |
| II | 13 | By [tidak terbaca] | - | Sumber: Bagian II No. 13, anggota ke-6. NIK tidak tercatat. TTL tanpa tanggal lengkap: "Jawa". Nama sebagian tidak terbaca; perlu verifikasi. |
| II | 17 | Johanes Falekon | - | Sumber: Bagian II No. 17, anggota ke-5. NIK tidak tercatat. |
| II | 18 | Albertus Jelahu | - | Sumber: Bagian II No. 18, anggota ke-1. NIK tidak tercatat. TTL tidak tercatat. |
| II | 18 | Anastasia A. Mertin | - | Sumber: Bagian II No. 18, anggota ke-2. NIK tidak tercatat. TTL tidak tercatat. |
| II | 18 | Claudius Abil Pui | - | Sumber: Bagian II No. 18, anggota ke-3. NIK tidak tercatat. TTL tidak tercatat. |
| II | 18 | Paulus Reskiano Pui | - | Sumber: Bagian II No. 18, anggota ke-4. NIK tidak tercatat. TTL tidak tercatat. |
| II | 20 | Istri | - | Sumber: Bagian II No. 20, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| II | 23 | Johana I. Wati | 531902252088860001 | Sumber: Bagian II No. 23, anggota ke-2. NIK sumber tidak valid: "531902252088860001". No. KK tidak tercatat. |
| II | 23 | Lista Sunardi | - | Sumber: Bagian II No. 23, anggota ke-6. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 27 | Juanita S. Pati | - | Sumber: Bagian II No. 27, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 27 | Paulus A. Burman | - | Sumber: Bagian II No. 27, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 27 | Rofiltus Karli | - | Sumber: Bagian II No. 27, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 28 | [Tidak terbaca] | - | Sumber: Bagian II No. 28, anggota ke-2. NIK tidak tercatat. TTL tidak tercatat. Nama tidak terbaca pada sumber; perlu verifikasi. |
| II | 29 | Petrus [tidak terbaca] | - | Sumber: Bagian II No. 29, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| II | 30 | Bernardus A. Rewok | - | Sumber: Bagian II No. 30, anggota ke-4. NIK tidak tercatat. TTL tidak tercatat. |
| II | 31 | Fransiskus G. Adol | - | Sumber: Bagian II No. 31, anggota ke-3. NIK tidak tercatat. TTL tidak tercatat. |
| II | 36 | Istri | - | Sumber: Bagian II No. 36, anggota ke-2. NIK tidak tercatat. No. KK sumber tidak valid: "53190231...". TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| II | 37 | Justina Nanat | - | Sumber: Bagian II No. 37, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 38 | Herman Jen | - | Sumber: Bagian II No. 38, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 38 | Istri | - | Sumber: Bagian II No. 38, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| II | 38 | Anak | - | Sumber: Bagian II No. 38, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 38 | Anak | - | Sumber: Bagian II No. 38, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 38 | Anak | - | Sumber: Bagian II No. 38, anggota ke-5. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 40 | Ronal Wado | - | Sumber: Bagian II No. 40, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |

## Warga Tanpa No. KK Valid

| Bagian | No. KK | Nama | No. KK sumber | Catatan |
| --- | --- | --- | --- | --- |
| I | 2 | Robertus Burno | - | Sumber: Bagian I No. 2, anggota ke-1. No. KK tidak tercatat. |
| I | 2 | Justina Wele | - | Sumber: Bagian I No. 2, anggota ke-2. No. KK tidak tercatat. |
| I | 2 | Aleks Alfan | - | Sumber: Bagian I No. 2, anggota ke-3. No. KK tidak tercatat. |
| I | 2 | Maria Elfi | - | Sumber: Bagian I No. 2, anggota ke-4. No. KK tidak tercatat. |
| I | 2 | Junita Redung | - | Sumber: Bagian I No. 2, anggota ke-5. No. KK tidak tercatat. |
| I | 2 | Wilfridus Goring | - | Sumber: Bagian I No. 2, anggota ke-6. No. KK tidak tercatat. |
| I | 3 | Benediktus Nama | - | Sumber: Bagian I No. 3, anggota ke-1. No. KK tidak tercatat. |
| I | 3 | Mena Imau | - | Sumber: Bagian I No. 3, anggota ke-2. No. KK tidak tercatat. |
| I | 3 | Oktasia Juni | - | Sumber: Bagian I No. 3, anggota ke-3. No. KK tidak tercatat. |
| I | 3 | Oktavius Suman | - | Sumber: Bagian I No. 3, anggota ke-4. No. KK tidak tercatat. |
| I | 3 | Afentus [tidak terbaca] | - | Sumber: Bagian I No. 3, anggota ke-5. No. KK tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 4 | Fransiskus Huber | 531902130411006... | Sumber: Bagian I No. 4, anggota ke-1. No. KK sumber tidak valid: "531902130411006...". |
| I | 4 | Lusia Ril | 531902130411006... | Sumber: Bagian I No. 4, anggota ke-2. No. KK sumber tidak valid: "531902130411006...". |
| I | 4 | Vandrianus Nofer | 531902130411006... | Sumber: Bagian I No. 4, anggota ke-3. No. KK sumber tidak valid: "531902130411006...". |
| I | 5 | Johanes Daruan | - | Sumber: Bagian I No. 5, anggota ke-1. No. KK tidak tercatat. |
| I | 5 | Istri | - | Sumber: Bagian I No. 5, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 5 | Anak | - | Sumber: Bagian I No. 5, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 5 | Anak | - | Sumber: Bagian I No. 5, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 8 | Maria Frida | - | Sumber: Bagian I No. 8, anggota ke-1. No. KK tidak tercatat. |
| I | 10 | Agnes Jenee | - | Sumber: Bagian I No. 10, anggota ke-1. No. KK tidak tercatat. |
| I | 10 | Sebastianus Edon | - | Sumber: Bagian I No. 10, anggota ke-2. No. KK tidak tercatat. |
| I | 11 | Januarius Putra | 53190826... | Sumber: Bagian I No. 11, anggota ke-1. No. KK sumber tidak valid: "53190826...". |
| I | 11 | Maria Lunut | 53190826... | Sumber: Bagian I No. 11, anggota ke-2. No. KK sumber tidak valid: "53190826...". |
| I | 11 | Egastasia Dini | 53190826... | Sumber: Bagian I No. 11, anggota ke-3. No. KK sumber tidak valid: "53190826...". |
| I | 11 | Saputra [tidak terbaca] | 53190826... | Sumber: Bagian I No. 11, anggota ke-4. NIK tidak tercatat. No. KK sumber tidak valid: "53190826...". TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 11 | [tidak terbaca] Jeika | 53190826... | Sumber: Bagian I No. 11, anggota ke-5. No. KK sumber tidak valid: "53190826...". Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 12 / 12A | Aleks Madur | 531902310708... | Sumber: Bagian I No. 12 / 12A, anggota ke-1. No. KK sumber tidak valid: "531902310708...". |
| I | 12 / 12A | Emilia Moe | 531902310708... | Sumber: Bagian I No. 12 / 12A, anggota ke-2. No. KK sumber tidak valid: "531902310708...". |
| I | 12 / 12A | Juliana Goreti | 531902310708... | Sumber: Bagian I No. 12 / 12A, anggota ke-3. NIK sumber tidak valid: "531902571600001". No. KK sumber tidak valid: "531902310708...". |
| I | 12 / 12A | Jovita Ermalia | 531902310708... | Sumber: Bagian I No. 12 / 12A, anggota ke-4. No. KK sumber tidak valid: "531902310708...". |
| I | 12 / 12A | Arlina Jani | 531902310708... | Sumber: Bagian I No. 12 / 12A, anggota ke-5. No. KK sumber tidak valid: "531902310708...". |
| I | 12 / 12A | Johana F. Degis | 531902310708... | Sumber: Bagian I No. 12 / 12A, anggota ke-6. No. KK sumber tidak valid: "531902310708...". |
| I | 12 / 12A | Domikus S. Elmi | 531902310708... | Sumber: Bagian I No. 12 / 12A, anggota ke-7. No. KK sumber tidak valid: "531902310708...". |
| I | 13 | Martinus Sanar | - | Sumber: Bagian I No. 13, anggota ke-1. No. KK tidak tercatat. |
| I | 13 | Elisabet Lisa | - | Sumber: Bagian I No. 13, anggota ke-2. No. KK tidak tercatat. |
| I | 13 | Agustinus Ngasang | - | Sumber: Bagian I No. 13, anggota ke-3. No. KK tidak tercatat. |
| I | 13 | Jeandrianus Tauris | - | Sumber: Bagian I No. 13, anggota ke-4. No. KK tidak tercatat. |
| I | 14 | Febrianus Doni | - | Sumber: Bagian I No. 14, anggota ke-1. No. KK tidak tercatat. |
| I | 14 | Rila Diana Dian | - | Sumber: Bagian I No. 14, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 16 | Paulus Lesing | - | Sumber: Bagian I No. 16, anggota ke-1. No. KK tidak tercatat. |
| I | 16 | Martina Min | - | Sumber: Bagian I No. 16, anggota ke-2. No. KK tidak tercatat. |
| I | 16 | [Tidak terbaca] | - | Sumber: Bagian I No. 16, anggota ke-3. No. KK tidak tercatat. Nama tidak terbaca pada sumber; perlu verifikasi. |
| I | 16 | Nadia Lesing | - | Sumber: Bagian I No. 16, anggota ke-4. No. KK tidak tercatat. |
| I | 16 | Ferdi Lesing | - | Sumber: Bagian I No. 16, anggota ke-5. No. KK tidak tercatat. |
| I | 19 | Lusianus Ako Gunawan | - | Sumber: Bagian I No. 19, anggota ke-1. No. KK tidak tercatat. |
| I | 19 | Tresia Pin | - | Sumber: Bagian I No. 19, anggota ke-2. NIK sumber tidak valid: "53190244024930002". No. KK tidak tercatat. |
| I | 19 | Michael R. Naufalman (Anak) | - | Sumber: Bagian I No. 19, anggota ke-3. No. KK tidak tercatat. |
| I | 19 | Shuduc Agustina Bjenca (Anak) | - | Sumber: Bagian I No. 19, anggota ke-4. No. KK tidak tercatat. |
| I | 20 | Sudirman Tote | - | Sumber: Bagian I No. 20, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 22 | Arnoldus [tidak terbaca] | - | Sumber: Bagian I No. 22, anggota ke-1. No. KK tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 22 | Sebastianus Lolong | - | Sumber: Bagian I No. 22, anggota ke-2. No. KK tidak tercatat. |
| I | 23 | Fransiskus Purnama | 5319021304110065 | Sumber: Bagian I No. 23, anggota ke-1. No. KK sumber ganda dengan Bagian I No. 67 (Felditus Ubin); No. KK dikosongkan agar tidak menebak. |
| I | 23 | Atiliana Titan | 5319021304110065 | Sumber: Bagian I No. 23, anggota ke-2. No. KK sumber ganda dengan Bagian I No. 67 (Felditus Ubin); No. KK dikosongkan agar tidak menebak. |
| I | 23 | Lusia Hanti | 5319021304110065 | Sumber: Bagian I No. 23, anggota ke-3. No. KK sumber ganda dengan Bagian I No. 67 (Felditus Ubin); No. KK dikosongkan agar tidak menebak. |
| I | 23 | Johana Amil | 5319021304110065 | Sumber: Bagian I No. 23, anggota ke-4. No. KK sumber ganda dengan Bagian I No. 67 (Felditus Ubin); No. KK dikosongkan agar tidak menebak. |
| I | 23 | Kristiano Natan Hoel (Anak) | 5319021304110065 | Sumber: Bagian I No. 23, anggota ke-5. No. KK sumber ganda dengan Bagian I No. 67 (Felditus Ubin); No. KK dikosongkan agar tidak menebak. |
| I | 27 | Aelianus Teling | - | Sumber: Bagian I No. 27, anggota ke-1. No. KK tidak tercatat. |
| I | 27 | Maria Arga M. | - | Sumber: Bagian I No. 27, anggota ke-2. No. KK tidak tercatat. |
| I | 27 | By Teling | - | Sumber: Bagian I No. 27, anggota ke-3. No. KK tidak tercatat. |
| I | 27 | Nehes Marclika (Anak) | - | Sumber: Bagian I No. 27, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Weli". Jenis kelamin sumber tidak valid: "-". |
| I | 33 | Genoveva Lajung | - | Sumber: Bagian I No. 33, anggota ke-1. No. KK tidak tercatat. |
| I | 36 | Donatus Jahut | - | Sumber: Bagian I No. 36, anggota ke-1. No. KK tidak tercatat. |
| I | 36 | Santriana Karaila | - | Sumber: Bagian I No. 36, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 36 | Nesti Yunita Danut | - | Sumber: Bagian I No. 36, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 36 | Regina [tidak terbaca] | - | Sumber: Bagian I No. 36, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 37 | Josep Palus | - | Sumber: Bagian I No. 37, anggota ke-1. No. KK tidak tercatat. |
| I | 37 | Monika Intis | - | Sumber: Bagian I No. 37, anggota ke-2. No. KK tidak tercatat. |
| I | 39 | Dodianus Gonsa | - | Sumber: Bagian I No. 39, anggota ke-1. No. KK tidak tercatat. |
| I | 39 | Emilia Daud | - | Sumber: Bagian I No. 39, anggota ke-2. No. KK tidak tercatat. |
| I | 39 | Asniana Oli Vera | - | Sumber: Bagian I No. 39, anggota ke-3. No. KK tidak tercatat. |
| I | 39 | Fikianus Sarigonsa | - | Sumber: Bagian I No. 39, anggota ke-4. No. KK tidak tercatat. |
| I | 39 | Fitriani M. Gonsa | - | Sumber: Bagian I No. 39, anggota ke-5. No. KK tidak tercatat. |
| I | 39 | Anak | - | Sumber: Bagian I No. 39, anggota ke-6. NIK tidak tercatat. No. KK tidak tercatat. TTL hanya tahun: "Weli, 2025". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 43 | Sisilia Inggul | - | Sumber: Bagian I No. 43, anggota ke-1. No. KK tidak tercatat. |
| I | 48 | Mina Lese | - | Sumber: Bagian I No. 48, anggota ke-1. No. KK tidak tercatat. |
| I | 51 | Martinus [tidak terbaca] | - | Sumber: Bagian I No. 51, anggota ke-1. No. KK tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 51 | Bibrana Gelung | - | Sumber: Bagian I No. 51, anggota ke-2. No. KK tidak tercatat. |
| I | 51 | Santus [tidak terbaca] | - | Sumber: Bagian I No. 51, anggota ke-3. No. KK tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 53 | Theresia Diur | 53190820... | Sumber: Bagian I No. 53, anggota ke-1. No. KK sumber tidak valid: "53190820...". |
| I | 53 | Saverius Evion | 53190820... | Sumber: Bagian I No. 53, anggota ke-2. No. KK sumber tidak valid: "53190820...". |
| I | 54 | Monika Ima | - | Sumber: Bagian I No. 54, anggota ke-1. No. KK tidak tercatat. |
| I | 54 | Monika Juit | - | Sumber: Bagian I No. 54, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Weli". |
| I | 58 | Sebina Anur | 53190231070805... | Sumber: Bagian I No. 58, anggota ke-1. No. KK sumber tidak valid: "53190231070805...". |
| I | 58 | Ang N. Danus | 53190231070805... | Sumber: Bagian I No. 58, anggota ke-2. No. KK sumber tidak valid: "53190231070805...". |
| I | 61 | Feliks Mujur | - | Sumber: Bagian I No. 61, anggota ke-1. No. KK tidak tercatat. |
| I | 61 | Dies Mama | - | Sumber: Bagian I No. 61, anggota ke-2. No. KK tidak tercatat. |
| I | 62 | Deelianus Jenaelut | - | Sumber: Bagian I No. 62, anggota ke-1. No. KK tidak tercatat. |
| I | 62 | Istri | - | Sumber: Bagian I No. 62, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 62 | Anak | - | Sumber: Bagian I No. 62, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 62 | Anak | - | Sumber: Bagian I No. 62, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 64 | Stefanus Doplero | - | Sumber: Bagian I No. 64, anggota ke-1. No. KK tidak tercatat. |
| I | 64 | Istri | - | Sumber: Bagian I No. 64, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 64 | Anak | - | Sumber: Bagian I No. 64, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 65 | Theresia Anul | - | Sumber: Bagian I No. 65, anggota ke-1. No. KK tidak tercatat. |
| I | 65 | Sisilia [tidak terbaca] | - | Sumber: Bagian I No. 65, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 66 | Gregorius Amir | - | Sumber: Bagian I No. 66, anggota ke-1. No. KK tidak tercatat. |
| I | 66 | [Tidak terbaca] | - | Sumber: Bagian I No. 66, anggota ke-2. No. KK tidak tercatat. Nama tidak terbaca pada sumber; perlu verifikasi. |
| I | 66 | Viktor Ocan Reli | - | Sumber: Bagian I No. 66, anggota ke-3. No. KK tidak tercatat. |
| I | 66 | Velisa N. Deana | - | Sumber: Bagian I No. 66, anggota ke-4. No. KK tidak tercatat. |
| I | 67 | Felditus Ubin | 5319021304110065 | Sumber: Bagian I No. 67, anggota ke-1. No. KK sumber ganda dengan Bagian I No. 23 (Fransiskus Purnama); No. KK dikosongkan agar tidak menebak. |
| I | 67 | Paulina A. Ningso | 5319021304110065 | Sumber: Bagian I No. 67, anggota ke-2. No. KK sumber ganda dengan Bagian I No. 23 (Fransiskus Purnama); No. KK dikosongkan agar tidak menebak. |
| I | 67 | Kavin T. Skolias | 5319021304110065 | Sumber: Bagian I No. 67, anggota ke-3. No. KK sumber ganda dengan Bagian I No. 23 (Fransiskus Purnama); No. KK dikosongkan agar tidak menebak. |
| I | 67 | Albian Abnu | 5319021304110065 | Sumber: Bagian I No. 67, anggota ke-4. No. KK sumber ganda dengan Bagian I No. 23 (Fransiskus Purnama); No. KK dikosongkan agar tidak menebak. |
| I | 67 | Inviola D. Cahaya | 5319021304110065 | Sumber: Bagian I No. 67, anggota ke-5. NIK sumber tidak valid: "53190213...". No. KK sumber ganda dengan Bagian I No. 23 (Fransiskus Purnama); No. KK dikosongkan agar tidak menebak. |
| I | 69 | Hendrikus Harelin | 531902310708... | Sumber: Bagian I No. 69, anggota ke-1. NIK sumber tidak valid: "531902010765002...". No. KK sumber tidak valid: "531902310708...". TTL ganda/tidak jelas: "Colol, 10-07-1970 / Weli, 01-07-1965". |
| I | 69 | Veronika Huer | 531902310708... | Sumber: Bagian I No. 69, anggota ke-2. No. KK sumber tidak valid: "531902310708...". TTL tidak tercatat. |
| I | 70 | Fidelis Jodin | - | Sumber: Bagian I No. 70, anggota ke-1. No. KK tidak tercatat. |
| I | 70 | Rosalia Jeminu | - | Sumber: Bagian I No. 70, anggota ke-2. No. KK tidak tercatat. |
| I | 70 | Flavianus A. Janto | - | Sumber: Bagian I No. 70, anggota ke-3. No. KK tidak tercatat. |
| I | 71 | Fransiskus Gunadi | 531908180200... | Sumber: Bagian I No. 71, anggota ke-1. NIK sumber tidak valid: "531902020596000...". No. KK sumber tidak valid: "531908180200...". |
| I | 71 | Istri | 531908180200... | Sumber: Bagian I No. 71, anggota ke-2. NIK tidak tercatat. No. KK sumber tidak valid: "531908180200...". TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 73 | Marta Dugu | 53190231070805... | Sumber: Bagian I No. 73, anggota ke-1. No. KK sumber tidak valid: "53190231070805...". |
| I | 73 | Paulus Sutri | 53190231070805... | Sumber: Bagian I No. 73, anggota ke-2. No. KK sumber tidak valid: "53190231070805...". |
| I | 74 | Afrem Tambus | - | Sumber: Bagian I No. 74, anggota ke-1. No. KK tidak tercatat. |
| I | 75 | Robertus Hasiman | - | Sumber: Bagian I No. 75, anggota ke-1. No. KK tidak tercatat. |
| I | 75 | Juelis Srikarti | - | Sumber: Bagian I No. 75, anggota ke-2. No. KK tidak tercatat. |
| I | 75 | Aprili Nadin | - | Sumber: Bagian I No. 75, anggota ke-3. No. KK tidak tercatat. |
| I | 77 | Lusi Lanu | - | Sumber: Bagian I No. 77, anggota ke-1. No. KK tidak tercatat. |
| I | 78 | Godianus Felorin | - | Sumber: Bagian I No. 78, anggota ke-1. NIK sumber tidak valid: "53190224909910003". No. KK tidak tercatat. |
| I | 78 | Maria R. Ayu | - | Sumber: Bagian I No. 78, anggota ke-2. NIK sumber tidak valid: "531902490599000...". No. KK tidak tercatat. |
| I | 78 | Eugesius A. Febrin | - | Sumber: Bagian I No. 78, anggota ke-3. No. KK tidak tercatat. |
| I | 78 | Epr[tidak terbaca] | - | Sumber: Bagian I No. 78, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 81 | Fransiskus Pahu | - | Sumber: Bagian I No. 81, anggota ke-1. NIK sumber tidak valid: "531902030764000...". No. KK tidak tercatat. |
| I | 81 | Veronika Handik | - | Sumber: Bagian I No. 81, anggota ke-2. No. KK tidak tercatat. |
| I | 81 | Ventus Wansa | - | Sumber: Bagian I No. 81, anggota ke-3. No. KK tidak tercatat. |
| I | 81 | Raftianus Sea | - | Sumber: Bagian I No. 81, anggota ke-4. No. KK tidak tercatat. |
| I | 82 | Fransiskus Jelesar | - | Sumber: Bagian I No. 82, anggota ke-1. No. KK tidak tercatat. |
| I | 82 | Istri | - | Sumber: Bagian I No. 82, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 84 | Stefanus Bombong | - | Sumber: Bagian I No. 84, anggota ke-1. No. KK tidak tercatat. |
| I | 84 | Santri Nonsi (Istri) | - | Sumber: Bagian I No. 84, anggota ke-2. NIK ganda dengan Kornelis Jadur; NIK dikosongkan agar unik. No. KK tidak tercatat. |
| I | 84 | Anak | - | Sumber: Bagian I No. 84, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 88 | Anggalus Luhur | - | Sumber: Bagian I No. 88, anggota ke-1. No. KK tidak tercatat. |
| I | 88 | Whilming Saminda (Istri) | - | Sumber: Bagian I No. 88, anggota ke-2. No. KK tidak tercatat. |
| I | 88 | Natalia Silva Daiman (Anak) | - | Sumber: Bagian I No. 88, anggota ke-3. No. KK tidak tercatat. |
| I | 89 | Bernadus Barus | - | Sumber: Bagian I No. 89, anggota ke-1. NIK ganda dengan Bernadus Badus; NIK dikosongkan agar unik. No. KK tidak tercatat. |
| I | 90 | Johanes Mbaguk | - | Sumber: Bagian I No. 90, anggota ke-1. No. KK tidak tercatat. |
| I | 91 | Hendrikus Abut | - | Sumber: Bagian I No. 91, anggota ke-1. No. KK tidak tercatat. |
| I | 91 | Veronika Mue | - | Sumber: Bagian I No. 91, anggota ke-2. No. KK tidak tercatat. |
| I | 91 | Ayen Abut | - | Sumber: Bagian I No. 91, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 92 | Heribertus Janto | - | Sumber: Bagian I No. 92, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 92 | Istri | - | Sumber: Bagian I No. 92, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 92 | Anak | - | Sumber: Bagian I No. 92, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 93 | Siprianus Jeandri | - | Sumber: Bagian I No. 93, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 93 | Istri | - | Sumber: Bagian I No. 93, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 93 | Anak | - | Sumber: Bagian I No. 93, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 93 | Anak | - | Sumber: Bagian I No. 93, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 94 | On Dondong | - | Sumber: Bagian I No. 94, anggota ke-1. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 95 | Adrianus Saswo | - | Sumber: Bagian I No. 95, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 95 | Istri | - | Sumber: Bagian I No. 95, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-5. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-6. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 1 | Fransiskus Lehot | - | Sumber: Bagian II No. 1, anggota ke-1. No. KK tidak tercatat. |
| II | 1 | Sisilia Min | - | Sumber: Bagian II No. 1, anggota ke-2. No. KK tidak tercatat. |
| II | 3 | Fitalis Maru | 531902130411... | Sumber: Bagian II No. 3, anggota ke-1. No. KK sumber tidak valid: "531902130411...". |
| II | 4 | Leonardus Candro | 53190806... | Sumber: Bagian II No. 4, anggota ke-1. No. KK sumber tidak valid: "53190806...". |
| II | 5 | Martina Onis | - | Sumber: Bagian II No. 5, anggota ke-1. No. KK tidak tercatat. |
| II | 9 | Ambrosius Jehasu | - | Sumber: Bagian II No. 9, anggota ke-1. No. KK tidak tercatat. |
| II | 9 | Johanes Jefi | - | Sumber: Bagian II No. 9, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Pos". |
| II | 10 | Adrianus Mansur | - | Sumber: Bagian II No. 10, anggota ke-1. No. KK tidak tercatat. |
| II | 10 | Justina Jelin | - | Sumber: Bagian II No. 10, anggota ke-2. No. KK tidak tercatat. |
| II | 11 | Leonardus Candra | - | Sumber: Bagian II No. 11, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Jawa". |
| II | 11 | [Tidak terbaca] | - | Sumber: Bagian II No. 11, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Pos". Nama tidak terbaca pada sumber; perlu verifikasi. |
| II | 19 | Andreas Tamu | 531902310708... | Sumber: Bagian II No. 19, anggota ke-1. No. KK sumber tidak valid: "531902310708...". |
| II | 19 | Emiliana Jenina | 531902310708... | Sumber: Bagian II No. 19, anggota ke-2. No. KK sumber tidak valid: "531902310708...". |
| II | 19 | Afridus Halu | 531902310708... | Sumber: Bagian II No. 19, anggota ke-3. No. KK sumber tidak valid: "531902310708...". |
| II | 19 | Adrianus Open | 531902310708... | Sumber: Bagian II No. 19, anggota ke-4. No. KK sumber tidak valid: "531902310708...". |
| II | 19 | Velma V. Ren | 531902310708... | Sumber: Bagian II No. 19, anggota ke-5. No. KK sumber tidak valid: "531902310708...". |
| II | 20 | Alelus Ferri | - | Sumber: Bagian II No. 20, anggota ke-1. No. KK tidak tercatat. |
| II | 20 | Istri | - | Sumber: Bagian II No. 20, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| II | 21 | Martinus Remi | 5319023107080575 | Sumber: Bagian II No. 21, anggota ke-1. No. KK sumber ganda dengan Bagian II No. 26 (Laurensius Jehabu); No. KK dikosongkan agar tidak menebak. |
| II | 21 | Maria Roseiri Lunus | 5319023107080575 | Sumber: Bagian II No. 21, anggota ke-2. No. KK sumber ganda dengan Bagian II No. 26 (Laurensius Jehabu); No. KK dikosongkan agar tidak menebak. |
| II | 21 | Velmina S. Dewi | 5319023107080575 | Sumber: Bagian II No. 21, anggota ke-3. No. KK sumber ganda dengan Bagian II No. 26 (Laurensius Jehabu); No. KK dikosongkan agar tidak menebak. |
| II | 23 | Johanes Suda Sunardi | - | Sumber: Bagian II No. 23, anggota ke-1. No. KK tidak tercatat. |
| II | 23 | Johana I. Wati | - | Sumber: Bagian II No. 23, anggota ke-2. NIK sumber tidak valid: "531902252088860001". No. KK tidak tercatat. |
| II | 23 | Erik Sunardi | - | Sumber: Bagian II No. 23, anggota ke-3. No. KK tidak tercatat. |
| II | 23 | Fian Sunardi | - | Sumber: Bagian II No. 23, anggota ke-4. No. KK tidak tercatat. |
| II | 23 | Bian Sunardi | - | Sumber: Bagian II No. 23, anggota ke-5. No. KK tidak tercatat. |
| II | 23 | Lista Sunardi | - | Sumber: Bagian II No. 23, anggota ke-6. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 24 | Johanes Man | - | Sumber: Bagian II No. 24, anggota ke-1. No. KK tidak tercatat. |
| II | 25 | Johanes Darvino Jenisen | - | Sumber: Bagian II No. 25, anggota ke-1. No. KK tidak tercatat. |
| II | 25 | Maria Seni | - | Sumber: Bagian II No. 25, anggota ke-2. No. KK tidak tercatat. |
| II | 25 | Katarina Putri Jenisen | - | Sumber: Bagian II No. 25, anggota ke-3. No. KK tidak tercatat. |
| II | 25 | Bergita Melsi Jenisen | - | Sumber: Bagian II No. 25, anggota ke-4. No. KK tidak tercatat. |
| II | 26 | Laurensius Jehabu | 5319023107080575 | Sumber: Bagian II No. 26, anggota ke-1. No. KK sumber ganda dengan Bagian II No. 21 (Martinus Remi); No. KK dikosongkan agar tidak menebak. |
| II | 26 | Osi Saben | 5319023107080575 | Sumber: Bagian II No. 26, anggota ke-2. No. KK sumber ganda dengan Bagian II No. 21 (Martinus Remi); No. KK dikosongkan agar tidak menebak. |
| II | 26 | Merselus R. Meto | 5319023107080575 | Sumber: Bagian II No. 26, anggota ke-3. No. KK sumber ganda dengan Bagian II No. 21 (Martinus Remi); No. KK dikosongkan agar tidak menebak. |
| II | 27 | Paskalis Roy Burman | - | Sumber: Bagian II No. 27, anggota ke-1. No. KK tidak tercatat. |
| II | 27 | Juanita S. Pati | - | Sumber: Bagian II No. 27, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 27 | Paulus A. Burman | - | Sumber: Bagian II No. 27, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 27 | Rofiltus Karli | - | Sumber: Bagian II No. 27, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 29 | Petrus [tidak terbaca] | - | Sumber: Bagian II No. 29, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| II | 29 | Agustinus Fani | - | Sumber: Bagian II No. 29, anggota ke-2. No. KK tidak tercatat. |
| II | 34 | Johanes Los | - | Sumber: Bagian II No. 34, anggota ke-1. No. KK tidak tercatat. |
| II | 34 | Kornelia Nurhayati | - | Sumber: Bagian II No. 34, anggota ke-2. No. KK tidak tercatat. |
| II | 34 | Fransiskus Darlos | - | Sumber: Bagian II No. 34, anggota ke-3. No. KK tidak tercatat. |
| II | 36 | Kasmir Deb | 53190231... | Sumber: Bagian II No. 36, anggota ke-1. No. KK sumber tidak valid: "53190231...". |
| II | 36 | Istri | 53190231... | Sumber: Bagian II No. 36, anggota ke-2. NIK tidak tercatat. No. KK sumber tidak valid: "53190231...". TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| II | 37 | Justina Nanat | - | Sumber: Bagian II No. 37, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 38 | Herman Jen | - | Sumber: Bagian II No. 38, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 38 | Istri | - | Sumber: Bagian II No. 38, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| II | 38 | Anak | - | Sumber: Bagian II No. 38, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 38 | Anak | - | Sumber: Bagian II No. 38, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 38 | Anak | - | Sumber: Bagian II No. 38, anggota ke-5. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 39 | Videlis Juni | - | Sumber: Bagian II No. 39, anggota ke-1. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 40 | Ronal Wado | - | Sumber: Bagian II No. 40, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |

## Tanggal Lahir Belum Lengkap

| Bagian | No. KK | Nama | TTL sumber | Catatan |
| --- | --- | --- | --- | --- |
| I | 1 | Maria A. Naujang | - | Sumber: Bagian I No. 1, anggota ke-4. TTL tidak tercatat. |
| I | 5 | Istri | - | Sumber: Bagian I No. 5, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 5 | Anak | - | Sumber: Bagian I No. 5, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 5 | Anak | - | Sumber: Bagian I No. 5, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 11 | Saputra [tidak terbaca] | - | Sumber: Bagian I No. 11, anggota ke-4. NIK tidak tercatat. No. KK sumber tidak valid: "53190826...". TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 14 | Rila Diana Dian | - | Sumber: Bagian I No. 14, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 20 | Sudirman Tote | - | Sumber: Bagian I No. 20, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 21 | Herman Lengkas | Jaar / Weli, 26-06-1986 | Sumber: Bagian I No. 21, anggota ke-1. TTL ganda/tidak jelas: "Jaar / Weli, 26-06-1986". |
| I | 26 | Anak [tidak terbaca] | - | Sumber: Bagian I No. 26, anggota ke-5. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 27 | Nehes Marclika (Anak) | Weli | Sumber: Bagian I No. 27, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Weli". Jenis kelamin sumber tidak valid: "-". |
| I | 31 | Marta Doli | Pos, 1992 | Sumber: Bagian I No. 31, anggota ke-2. TTL hanya tahun: "Pos, 1992". |
| I | 36 | Santriana Karaila | - | Sumber: Bagian I No. 36, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 36 | Nesti Yunita Danut | - | Sumber: Bagian I No. 36, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 36 | Regina [tidak terbaca] | - | Sumber: Bagian I No. 36, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 38 | Istri | - | Sumber: Bagian I No. 38, anggota ke-2. NIK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 39 | Anak | Weli, 2025 | Sumber: Bagian I No. 39, anggota ke-6. NIK tidak tercatat. No. KK tidak tercatat. TTL hanya tahun: "Weli, 2025". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 40 | El[tidak terbaca] | - | Sumber: Bagian I No. 40, anggota ke-4. NIK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 42 | Alosius Band | - | Sumber: Bagian I No. 42, anggota ke-1. TTL tidak tercatat. |
| I | 42 | Rosalia Dinda | - | Sumber: Bagian I No. 42, anggota ke-2. TTL tidak tercatat. |
| I | 42 | Viktorianus Amir | - | Sumber: Bagian I No. 42, anggota ke-3. TTL tidak tercatat. |
| I | 42 | Defranus Darman | - | Sumber: Bagian I No. 42, anggota ke-4. TTL tidak tercatat. |
| I | 42 | Johanes Jesen | - | Sumber: Bagian I No. 42, anggota ke-5. TTL tidak tercatat. |
| I | 44 | Anak | - | Sumber: Bagian I No. 44, anggota ke-6. NIK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 52 | Marselus Oping | - | Sumber: Bagian I No. 52, anggota ke-1. NIK tidak tercatat. TTL tidak tercatat. |
| I | 54 | Monika Juit | Weli | Sumber: Bagian I No. 54, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Weli". |
| I | 55 | Laurens Man | Weli, 07-1969 | Sumber: Bagian I No. 55, anggota ke-1. TTL hanya bulan-tahun: "Weli, 07-1969". |
| I | 57 | Hendrikus Leven | - | Sumber: Bagian I No. 57, anggota ke-1. TTL tidak tercatat. |
| I | 57 | Istri | - | Sumber: Bagian I No. 57, anggota ke-2. NIK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 57 | Anak | - | Sumber: Bagian I No. 57, anggota ke-3. NIK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 62 | Istri | - | Sumber: Bagian I No. 62, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 62 | Anak | - | Sumber: Bagian I No. 62, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 62 | Anak | - | Sumber: Bagian I No. 62, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 64 | Istri | - | Sumber: Bagian I No. 64, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 64 | Anak | - | Sumber: Bagian I No. 64, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 65 | Sisilia [tidak terbaca] | - | Sumber: Bagian I No. 65, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 68 | Maria Bie | Marang, 01-07-19... | Sumber: Bagian I No. 68, anggota ke-2. TTL tidak dapat dibaca: "Marang, 01-07-19...". |
| I | 69 | Hendrikus Harelin | Colol, 10-07-1970 / Weli, 01-07-1965 | Sumber: Bagian I No. 69, anggota ke-1. NIK sumber tidak valid: "531902010765002...". No. KK sumber tidak valid: "531902310708...". TTL ganda/tidak jelas: "Colol, 10-07-1970 / Weli, 01-07-1965". |
| I | 69 | Veronika Huer | - | Sumber: Bagian I No. 69, anggota ke-2. No. KK sumber tidak valid: "531902310708...". TTL tidak tercatat. |
| I | 71 | Istri | - | Sumber: Bagian I No. 71, anggota ke-2. NIK tidak tercatat. No. KK sumber tidak valid: "531908180200...". TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 72 | Biata K. [tidak terbaca] | - | Sumber: Bagian I No. 72, anggota ke-5. NIK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 82 | Istri | - | Sumber: Bagian I No. 82, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 84 | Anak | - | Sumber: Bagian I No. 84, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 86 | Rikardus Elieser Dasur | - | Sumber: Bagian I No. 86, anggota ke-4. TTL tidak tercatat. |
| I | 87 | Mariana Edwin Mitan | - | Sumber: Bagian I No. 87, anggota ke-4. NIK tidak tercatat. TTL tidak tercatat. |
| I | 91 | Ayen Abut | - | Sumber: Bagian I No. 91, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 92 | Heribertus Janto | - | Sumber: Bagian I No. 92, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 92 | Istri | - | Sumber: Bagian I No. 92, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 92 | Anak | - | Sumber: Bagian I No. 92, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 93 | Siprianus Jeandri | - | Sumber: Bagian I No. 93, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 93 | Istri | - | Sumber: Bagian I No. 93, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 93 | Anak | - | Sumber: Bagian I No. 93, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 93 | Anak | - | Sumber: Bagian I No. 93, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 94 | On Dondong | - | Sumber: Bagian I No. 94, anggota ke-1. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 95 | Adrianus Saswo | - | Sumber: Bagian I No. 95, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| I | 95 | Istri | - | Sumber: Bagian I No. 95, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-5. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-6. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 6 | Alda Sadur | Jawa | Sumber: Bagian II No. 6, anggota ke-5. NIK tidak tercatat. TTL tanpa tanggal lengkap: "Jawa". |
| II | 9 | Johanes Jefi | Pos | Sumber: Bagian II No. 9, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Pos". |
| II | 11 | Leonardus Candra | Jawa | Sumber: Bagian II No. 11, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Jawa". |
| II | 11 | [Tidak terbaca] | Pos | Sumber: Bagian II No. 11, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Pos". Nama tidak terbaca pada sumber; perlu verifikasi. |
| II | 13 | Bonifasius Umar | Jawa, 15-07-19... | Sumber: Bagian II No. 13, anggota ke-1. TTL tidak dapat dibaca: "Jawa, 15-07-19...". |
| II | 13 | By [tidak terbaca] | Jawa | Sumber: Bagian II No. 13, anggota ke-6. NIK tidak tercatat. TTL tanpa tanggal lengkap: "Jawa". Nama sebagian tidak terbaca; perlu verifikasi. |
| II | 18 | Albertus Jelahu | - | Sumber: Bagian II No. 18, anggota ke-1. NIK tidak tercatat. TTL tidak tercatat. |
| II | 18 | Anastasia A. Mertin | - | Sumber: Bagian II No. 18, anggota ke-2. NIK tidak tercatat. TTL tidak tercatat. |
| II | 18 | Claudius Abil Pui | - | Sumber: Bagian II No. 18, anggota ke-3. NIK tidak tercatat. TTL tidak tercatat. |
| II | 18 | Paulus Reskiano Pui | - | Sumber: Bagian II No. 18, anggota ke-4. NIK tidak tercatat. TTL tidak tercatat. |
| II | 20 | Istri | - | Sumber: Bagian II No. 20, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| II | 23 | Lista Sunardi | - | Sumber: Bagian II No. 23, anggota ke-6. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 27 | Juanita S. Pati | - | Sumber: Bagian II No. 27, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 27 | Paulus A. Burman | - | Sumber: Bagian II No. 27, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 27 | Rofiltus Karli | - | Sumber: Bagian II No. 27, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 28 | [Tidak terbaca] | - | Sumber: Bagian II No. 28, anggota ke-2. NIK tidak tercatat. TTL tidak tercatat. Nama tidak terbaca pada sumber; perlu verifikasi. |
| II | 29 | Petrus [tidak terbaca] | - | Sumber: Bagian II No. 29, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| II | 30 | Bernardus A. Rewok | - | Sumber: Bagian II No. 30, anggota ke-4. NIK tidak tercatat. TTL tidak tercatat. |
| II | 31 | Fransiskus G. Adol | - | Sumber: Bagian II No. 31, anggota ke-3. NIK tidak tercatat. TTL tidak tercatat. |
| II | 32 | Martinus Darot | - | Sumber: Bagian II No. 32, anggota ke-1. TTL tidak tercatat. |
| II | 32 | Veronika Min | - | Sumber: Bagian II No. 32, anggota ke-2. TTL tidak tercatat. |
| II | 36 | Istri | - | Sumber: Bagian II No. 36, anggota ke-2. NIK tidak tercatat. No. KK sumber tidak valid: "53190231...". TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| II | 37 | Justina Nanat | - | Sumber: Bagian II No. 37, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 38 | Herman Jen | - | Sumber: Bagian II No. 38, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 38 | Istri | - | Sumber: Bagian II No. 38, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| II | 38 | Anak | - | Sumber: Bagian II No. 38, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 38 | Anak | - | Sumber: Bagian II No. 38, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 38 | Anak | - | Sumber: Bagian II No. 38, anggota ke-5. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 39 | Videlis Juni | - | Sumber: Bagian II No. 39, anggota ke-1. No. KK tidak tercatat. TTL tidak tercatat. |
| II | 40 | Ronal Wado | - | Sumber: Bagian II No. 40, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. |

## Nama Placeholder / Tidak Terbaca

| Bagian | No. KK | Nama sumber | Catatan |
| --- | --- | --- | --- |
| I | 5 | Istri | Sumber: Bagian I No. 5, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 5 | Anak | Sumber: Bagian I No. 5, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 5 | Anak | Sumber: Bagian I No. 5, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 18 | Istri | Sumber: Bagian I No. 18, anggota ke-3. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 35 | Istri | Sumber: Bagian I No. 35, anggota ke-2. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 38 | Istri | Sumber: Bagian I No. 38, anggota ke-2. NIK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 39 | Anak | Sumber: Bagian I No. 39, anggota ke-6. NIK tidak tercatat. No. KK tidak tercatat. TTL hanya tahun: "Weli, 2025". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 44 | Anak | Sumber: Bagian I No. 44, anggota ke-6. NIK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 57 | Istri | Sumber: Bagian I No. 57, anggota ke-2. NIK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 57 | Anak | Sumber: Bagian I No. 57, anggota ke-3. NIK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 62 | Istri | Sumber: Bagian I No. 62, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 62 | Anak | Sumber: Bagian I No. 62, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 62 | Anak | Sumber: Bagian I No. 62, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 64 | Istri | Sumber: Bagian I No. 64, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 64 | Anak | Sumber: Bagian I No. 64, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 71 | Istri | Sumber: Bagian I No. 71, anggota ke-2. NIK tidak tercatat. No. KK sumber tidak valid: "531908180200...". TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 82 | Istri | Sumber: Bagian I No. 82, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 84 | Anak | Sumber: Bagian I No. 84, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 92 | Istri | Sumber: Bagian I No. 92, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 92 | Anak | Sumber: Bagian I No. 92, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 93 | Istri | Sumber: Bagian I No. 93, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 93 | Anak | Sumber: Bagian I No. 93, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 93 | Anak | Sumber: Bagian I No. 93, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Istri | Sumber: Bagian I No. 95, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| I | 95 | Anak | Sumber: Bagian I No. 95, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | Sumber: Bagian I No. 95, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | Sumber: Bagian I No. 95, anggota ke-5. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | Sumber: Bagian I No. 95, anggota ke-6. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 20 | Istri | Sumber: Bagian II No. 20, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| II | 36 | Istri | Sumber: Bagian II No. 36, anggota ke-2. NIK tidak tercatat. No. KK sumber tidak valid: "53190231...". TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| II | 38 | Istri | Sumber: Bagian II No. 38, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama placeholder "Istri"; perlu dilengkapi. |
| II | 38 | Anak | Sumber: Bagian II No. 38, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 38 | Anak | Sumber: Bagian II No. 38, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 38 | Anak | Sumber: Bagian II No. 38, anggota ke-5. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 3 | Afentus [tidak terbaca] | Sumber: Bagian I No. 3, anggota ke-5. No. KK tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 11 | Saputra [tidak terbaca] | Sumber: Bagian I No. 11, anggota ke-4. NIK tidak tercatat. No. KK sumber tidak valid: "53190826...". TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 11 | [tidak terbaca] Jeika | Sumber: Bagian I No. 11, anggota ke-5. No. KK sumber tidak valid: "53190826...". Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 16 | [tidak terbaca] | Sumber: Bagian I No. 16, anggota ke-3. No. KK tidak tercatat. Nama tidak terbaca pada sumber; perlu verifikasi. |
| I | 22 | Arnoldus [tidak terbaca] | Sumber: Bagian I No. 22, anggota ke-1. No. KK tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 26 | Anak [tidak terbaca] | Sumber: Bagian I No. 26, anggota ke-5. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 34 | [tidak terbaca] | Sumber: Bagian I No. 34, anggota ke-2. NIK tidak tercatat. Nama tidak terbaca pada sumber; perlu verifikasi. |
| I | 36 | Regina [tidak terbaca] | Sumber: Bagian I No. 36, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 40 | El[tidak terbaca] | Sumber: Bagian I No. 40, anggota ke-4. NIK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 51 | Martinus [tidak terbaca] | Sumber: Bagian I No. 51, anggota ke-1. No. KK tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 51 | Santus [tidak terbaca] | Sumber: Bagian I No. 51, anggota ke-3. No. KK tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 59 | Oktatana [tidak terbaca] | Sumber: Bagian I No. 59, anggota ke-3. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 65 | Sisilia [tidak terbaca] | Sumber: Bagian I No. 65, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 66 | [tidak terbaca] | Sumber: Bagian I No. 66, anggota ke-2. No. KK tidak tercatat. Nama tidak terbaca pada sumber; perlu verifikasi. |
| I | 72 | Asmita [tidak terbaca] | Sumber: Bagian I No. 72, anggota ke-3. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 72 | Biata K. [tidak terbaca] | Sumber: Bagian I No. 72, anggota ke-5. NIK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 78 | Epr[tidak terbaca] | Sumber: Bagian I No. 78, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 86 | [tidak terbaca] | Sumber: Bagian I No. 86, anggota ke-5. Nama tidak terbaca pada sumber; perlu verifikasi. |
| II | 2 | Herning [tidak terbaca] | Sumber: Bagian II No. 2, anggota ke-1. Nama sebagian tidak terbaca; perlu verifikasi. |
| II | 11 | [tidak terbaca] | Sumber: Bagian II No. 11, anggota ke-2. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Pos". Nama tidak terbaca pada sumber; perlu verifikasi. |
| II | 12 | Adiman [tidak terbaca] | Sumber: Bagian II No. 12, anggota ke-3. Nama sebagian tidak terbaca; perlu verifikasi. |
| II | 13 | By [tidak terbaca] | Sumber: Bagian II No. 13, anggota ke-6. NIK tidak tercatat. TTL tanpa tanggal lengkap: "Jawa". Nama sebagian tidak terbaca; perlu verifikasi. |
| II | 28 | [tidak terbaca] | Sumber: Bagian II No. 28, anggota ke-2. NIK tidak tercatat. TTL tidak tercatat. Nama tidak terbaca pada sumber; perlu verifikasi. |
| II | 29 | Petrus [tidak terbaca] | Sumber: Bagian II No. 29, anggota ke-1. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Nama sebagian tidak terbaca; perlu verifikasi. |

## Jenis Kelamin Tidak Valid

| Bagian | No. KK | Nama | L/P sumber | Catatan |
| --- | --- | --- | --- | --- |
| I | 26 | Anak [tidak terbaca] | - | Sumber: Bagian I No. 26, anggota ke-5. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 27 | Nehes Marclika (Anak) | - | Sumber: Bagian I No. 27, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tanpa tanggal lengkap: "Weli". Jenis kelamin sumber tidak valid: "-". |
| I | 28 | Jivan Eva N. Labur | L/P | Sumber: Bagian I No. 28, anggota ke-3. Jenis kelamin sumber tidak valid: "L/P". |
| I | 44 | Anak | - | Sumber: Bagian I No. 44, anggota ke-6. NIK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 57 | Anak | - | Sumber: Bagian I No. 57, anggota ke-3. NIK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 62 | Anak | - | Sumber: Bagian I No. 62, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 64 | Anak | - | Sumber: Bagian I No. 64, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 78 | Epr[tidak terbaca] | - | Sumber: Bagian I No. 78, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama sebagian tidak terbaca; perlu verifikasi. |
| I | 93 | Anak | - | Sumber: Bagian I No. 93, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-5. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| I | 95 | Anak | - | Sumber: Bagian I No. 95, anggota ke-6. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 38 | Anak | - | Sumber: Bagian II No. 38, anggota ke-3. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 38 | Anak | - | Sumber: Bagian II No. 38, anggota ke-4. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |
| II | 38 | Anak | - | Sumber: Bagian II No. 38, anggota ke-5. NIK tidak tercatat. No. KK tidak tercatat. TTL tidak tercatat. Jenis kelamin sumber tidak valid: "-". Nama placeholder "Anak"; perlu dilengkapi. |

## NIK Ganda

| NIK | Nama | Bagian | No. KK | Keputusan |
| --- | --- | --- | --- | --- |
| 5319020107580019 | Bernadus Badus | I | 46 | NIK dipertahankan |
| 5319020107580019 | Bernadus Barus | I | 89 | NIK dikosongkan (NULL) |
| 5319027003710001 | Kornelis Jadur | I | 83 | NIK dipertahankan |
| 5319027003710001 | Santri Nonsi (Istri) | I | 84 | NIK dikosongkan (NULL) |

## No. KK Ganda

| No. KK | Jumlah rumah tangga | Bagian / No. KK | Keputusan |
| --- | --- | --- | --- |
| 5319021304110065 | 2 | I-23 (Fransiskus Purnama), I-67 (Felditus Ubin) | Semua No. KK dikosongkan (NULL) karena pemilik sah tidak dapat dipastikan. |
| 5319023107080575 | 2 | II-21 (Martinus Remi), II-26 (Laurensius Jehabu) | Semua No. KK dikosongkan (NULL) karena pemilik sah tidak dapat dipastikan. |
