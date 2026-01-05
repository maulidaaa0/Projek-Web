<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest View</title>
    <!-- CDN fallback agar tidak perlu Vite build untuk halaman tamu -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">
    <div class="max-w-6xl mx-auto px-4 py-10 space-y-10">
        <header class="space-y-2">
            <p class="text-sm text-amber-700 font-semibold">Tamu</p>
            <h1 class="text-3xl font-bold">Data Cuti (Read Only)</h1>
            <p class="text-gray-600">Tamu hanya dapat melihat data. Login sebagai user untuk favorit/ajukan perubahan, atau admin untuk kelola penuh.</p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="/login" class="inline-flex items-center px-4 py-2 rounded-md bg-white border border-gray-300 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">Login User</a>
                <a href="/admin/login" class="inline-flex items-center px-4 py-2 rounded-md bg-amber-600 text-sm font-semibold text-white shadow-sm hover:bg-amber-700">Login Admin</a>
            </div>
        </header>

        <section class="bg-white shadow-sm rounded-lg border border-gray-200">
            <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">Departemen</h2>
                    <p class="text-sm text-gray-500">Maks 20 data pertama.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Nama</th>
                            <th class="px-4 py-2 text-left">Lokasi</th>
                            <th class="px-4 py-2 text-left">Pegawai</th>
                            <th class="px-4 py-2 text-left">Manajer</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($departemen as $item)
                            <tr class="odd:bg-white even:bg-gray-50">
                                <td class="px-4 py-2">{{ $item->ID_DEPARTEMEN }}</td>
                                <td class="px-4 py-2">{{ $item->NAMA_DEPARTEMEN }}</td>
                                <td class="px-4 py-2">{{ $item->LOKASI }}</td>
                                <td class="px-4 py-2">{{ $item->pegawai->NAMA ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $item->manajer->NAMA ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td class="px-4 py-3 text-center text-gray-500" colspan="5">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white shadow-sm rounded-lg border border-gray-200">
            <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">Jenis Cuti</h2>
                    <p class="text-sm text-gray-500">Maks 20 data pertama.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Nama</th>
                            <th class="px-4 py-2 text-left">Hari Maks</th>
                            <th class="px-4 py-2 text-left">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jenisCuti as $item)
                            <tr class="odd:bg-white even:bg-gray-50">
                                <td class="px-4 py-2">{{ $item->ID_JENIS_CUTI }}</td>
                                <td class="px-4 py-2">{{ $item->NAMA_JENIS }}</td>
                                <td class="px-4 py-2">{{ $item->JUMLAH_HARI_MAKSIMAL }}</td>
                                <td class="px-4 py-2">{{ $item->DESKRIPSI }}</td>
                            </tr>
                        @empty
                            <tr><td class="px-4 py-3 text-center text-gray-500" colspan="4">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white shadow-sm rounded-lg border border-gray-200">
            <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">Pengajuan Cuti</h2>
                    <p class="text-sm text-gray-500">Maks 20 data pertama.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Pegawai</th>
                            <th class="px-4 py-2 text-left">Jenis</th>
                            <th class="px-4 py-2 text-left">Manajer</th>
                            <th class="px-4 py-2 text-left">Mulai</th>
                            <th class="px-4 py-2 text-left">Selesai</th>
                            <th class="px-4 py-2 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengajuan as $item)
                            <tr class="odd:bg-white even:bg-gray-50">
                                <td class="px-4 py-2">{{ $item->ID_PENGAJUAN }}</td>
                                <td class="px-4 py-2">{{ $item->pegawai->NAMA ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $item->jenisCuti->NAMA_JENIS ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $item->manajer->NAMA ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $item->TANGGAL_MULAI }}</td>
                                <td class="px-4 py-2">{{ $item->TANGGAL_SELESAI }}</td>
                                <td class="px-4 py-2">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold
                                        @class([
                                            'bg-yellow-100 text-yellow-800' => $item->STATUS === 'pending',
                                            'bg-green-100 text-green-800' => $item->STATUS === 'disetujui',
                                            'bg-red-100 text-red-800' => $item->STATUS === 'ditolak',
                                            'bg-gray-100 text-gray-800' => ! in_array($item->STATUS, ['pending','disetujui','ditolak']),
                                        ])">
                                        {{ $item->STATUS ?? '-' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="px-4 py-3 text-center text-gray-500" colspan="7">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>
