Halo, {!! $lostItem->user->name !!}.

Email pemberitahuan ini dikirim ke {!! $lostItem->user->email !!} karena ada pengguna yang mengajukan penemuan untuk laporan kehilangan Anda.

Barang Anda Mungkin Ditemukan

Laporan kehilangan: {!! $lostItem->title !!}

{!! $finder->name !!} melaporkan bahwa ia menemukan barang yang cocok dengan laporan kehilangan Anda ({!! $lostItem->title !!}).

Keterangan penemuan: {!! $findingDescription !!}

Silakan periksa barang temuan tersebut dan ajukan klaim kepemilikan agar petugas dapat memverifikasi kecocokan ciri barang Anda.

Ajukan klaim barang: {!! route('klaim.create', $foundItem) !!}

Email ini dikirim otomatis oleh {!! config('app.name', 'SEEKA') !!}. Jangan balas email ini.

&copy; {{ date('Y') }} {!! config('app.name', 'SEEKA') !!}
