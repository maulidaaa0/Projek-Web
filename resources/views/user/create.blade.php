<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Cuti Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('user.dashboard') }}" class="text-blue-600 hover:text-blue-700 mr-4">← Kembali</a>
                    <h1 class="text-xl font-semibold text-gray-900">Ajukan Cuti Baru</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-700">{{ Auth::user()->name ?? Auth::user()->email }}</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <form method="POST" action="{{ route('user.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pegawai</label>
                    <select name="ID_PEGAWAI" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Pegawai</option>
                        @foreach($pegawais as $pegawai)
                            <option value="{{ $pegawai->ID_PEGAWAI }}">{{ $pegawai->NAMA }}</option>
                        @endforeach
                    </select>
                    @error('ID_PEGAWAI')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Cuti</label>
                    <select name="ID_JENIS_CUTI" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Jenis Cuti</option>
                        @foreach($jenisCutis as $jenis)
                            <option value="{{ $jenis->ID_JENIS_CUTI }}">{{ $jenis->NAMA_JENIS }} (Max: {{ $jenis->JUMLAH_HARI_MAKSIMAL }} hari)</option>
                        @endforeach
                    </select>
                    @error('ID_JENIS_CUTI')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Manajer</label>
                    <select name="ID_MANAJER" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih Manajer</option>
                        @foreach($manajers as $manajer)
                            <option value="{{ $manajer->ID_MANAJER }}">{{ $manajer->NAMA }}</option>
                        @endforeach
                    </select>
                    @error('ID_MANAJER')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                        <input type="date" name="TANGGAL_MULAI" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        @error('TANGGAL_MULAI')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                        <input type="date" name="TANGGAL_SELESAI" required class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        @error('TANGGAL_SELESAI')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <a href="{{ route('user.dashboard') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        Ajukan Cuti
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
