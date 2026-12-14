# Benchmark Cache Halaman Publik

## Cara ukur

Script `scripts/measure-public-load.ps1` mengukur durasi request HTTP sampai isi HTML selesai diterima. Pengukuran ini bukan waktu render penuh browser dan tidak memasukkan waktu unduh gambar, font, atau aset CDN.

Contoh di PowerShell:

```powershell
powershell.exe -NoProfile -ExecutionPolicy Bypass -File scripts/measure-public-load.ps1 -Url http://127.0.0.1:8000/ -Requests 10 -WarmupRequests 2
```

Gunakan URL, jumlah request, database, server, dan kondisi mesin yang sama untuk membandingkan hasil. Dua request pemanasan tidak dihitung. `AverageMs`, `MedianMs`, dan `P95Ms` adalah waktu respons dalam milidetik.

## Hasil lokal

Diukur pada halaman katalog `/` dengan database staging SQLite dan Laravel development server. Kedua putaran menerima HTTP 200 dan menghasilkan HTML sebesar 229.592 byte.

Data yang ada di database staging pada saat pengukuran:

| Tabel | Jumlah baris |
|---|---:|
| Users (disalin dari sumber) | 3 |
| Categories | 5 |
| Products | 20 |
| Tags | 13 |
| Orders | 24 |
| Order items | 47 |
| Promos | 3 |
| Cash transactions | 14 |
| Materials | 5 |
| Stock movements | 5 |
| Announcements | 2 |
| Banks | 2 |
| Material categories / units | 5 / 5 |

| Kondisi | Request terukur | Rata-rata | Median | P95 | Minimum | Maksimum |
|---|---:|---:|---:|---:|---:|---:|
| Sebelum cache | 10 | 115,78 ms | 89,42 ms | 234,61 ms | 75,21 ms | 234,61 ms |
| Setelah cache, putaran pertama | 10 | 91,85 ms | 85,77 ms | 135,78 ms | 80,45 ms | 135,78 ms |
| Setelah cache, pengulangan | 10 | 122,60 ms | 93,32 ms | 290,69 ms | 75,13 ms | 290,69 ms |

Putaran pertama tampak lebih cepat, tetapi pengulangan menghasilkan median sedikit lebih tinggi dari baseline. Variasi ini menunjukkan bahwa pengukuran 10 request pada development server lokal belum membuktikan peningkatan waktu respons yang konsisten. Cache mengurangi pembacaan data katalog berulang; untuk kesimpulan performa, ukur beberapa putaran di staging hosting dengan jumlah data dan kondisi yang sama.

## Data yang dicache

Kategori, produk beserta kategori, promo publik, promo yang dipakai untuk hitung harga, dan pengumuman publik disimpan 5 menit melalui cache database. Cache memakai array atribut model, lalu menghidrasinya kembali menjadi model Eloquent; cache tidak menyimpan objek model terserialisasi.

Saat model produk, kategori, promo, atau pengumuman disimpan atau dihapus melalui aplikasi, key terkait dihapus agar perubahan segera tampil. Jika ada perubahan langsung melalui SQL, data publik dapat tertahan sampai TTL 5 menit habis.
