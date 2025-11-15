<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $nama
 * @property string|null $deskripsi
 * @property string|null $jumlah
 * @property string|null $lokasi
 * @property string|null $kategori
 * @property string|null $foto
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kerusakan> $kerusakan
 * @property-read int|null $kerusakan_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Peminjaman> $peminjaman
 * @property-read int|null $peminjaman_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereJumlah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereLokasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Asset whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperAsset {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama
 * @property string|null $deskripsi
 * @property string|null $kapasitas
 * @property string|null $lokasi
 * @property string|null $foto
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $kategori_id
 * @property-read \App\Models\KategoriFasilitas|null $kategori
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kerusakan> $kerusakan
 * @property-read int|null $kerusakan_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Peminjaman> $peminjaman
 * @property-read int|null $peminjaman_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fasilitas newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fasilitas newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fasilitas query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fasilitas whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fasilitas whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fasilitas whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fasilitas whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fasilitas whereKapasitas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fasilitas whereKategoriId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fasilitas whereLokasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fasilitas whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fasilitas whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Fasilitas whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperFasilitas {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Fasilitas> $fasilitas
 * @property-read int|null $fasilitas_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriFasilitas newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriFasilitas newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriFasilitas query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriFasilitas whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriFasilitas whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriFasilitas whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriFasilitas whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperKategoriFasilitas {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int|null $fasilitas_id
 * @property int|null $asset_id
 * @property string $deskripsi
 * @property string|null $foto
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Asset|null $asset
 * @property-read \App\Models\Fasilitas|null $fasilitas
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kerusakan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kerusakan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kerusakan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kerusakan whereAssetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kerusakan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kerusakan whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kerusakan whereFasilitasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kerusakan whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kerusakan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kerusakan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kerusakan whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Kerusakan whereUserId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperKerusakan {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int|null $fasilitas_id
 * @property int|null $asset_id
 * @property string $tanggal_mulai
 * @property string $tanggal_selesai
 * @property string $kondisi_awal
 * @property string $kondisi_akhir
 * @property string|null $foto_awal
 * @property string|null $foto_akhir
 * @property string|null $keterangan
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Asset|null $asset
 * @property-read \App\Models\Fasilitas|null $fasilitas
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereAssetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereFasilitasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereFotoAkhir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereFotoAwal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereKondisiAkhir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereKondisiAwal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereTanggalMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereTanggalSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Peminjaman whereUserId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperPeminjaman {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int|null $asset_id
 * @property string|null $nama_peminjam
 * @property string|null $nama_barang
 * @property int $jumlah
 * @property string $tanggal_pinjam
 * @property string|null $tanggal_kembali
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Asset|null $barang
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang whereAssetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang whereJumlah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang whereNamaBarang($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang whereNamaPeminjam($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang whereTanggalKembali($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang whereTanggalPinjam($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PeminjamanBarang whereUserId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperPeminjamanBarang {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $username
 * @property string $name
 * @property string $nik
 * @property string $alamat
 * @property string $no_hp
 * @property string $email
 * @property string|null $email_verified_at
 * @property string $password
 * @property string $role
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kerusakan> $kerusakan
 * @property-read int|null $kerusakan_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Peminjaman> $peminjaman
 * @property-read int|null $peminjaman_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereNoHp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUsername($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperUser {}
}

