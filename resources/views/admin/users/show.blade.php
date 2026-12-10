@extends('layouts.admin')

@section('title', 'Detail Akun')

@section('content')
<div class="max-w-4xl space-y-6">
            <!-- Header & Tombol Kembali -->
            <div class="flex flex-wrap justify-between items-center gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Detail Akun Pengguna</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Periksa kelengkapan data identitas, KTM, dan status pembayaran pendaftaran pengguna.</p>
                </div>

                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 bg-white hover:bg-sky-50 text-[#0284C7] border border-sky-200 px-4 py-2 rounded-xl text-xs font-semibold transition shadow-2xs">
                    <span>← Kembali ke Daftar Akun</span>
                </a>
            </div>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Card Informasi Detail -->
            <div class="bg-white p-6 md:p-8 rounded-2xl border border-sky-100 shadow-xs space-y-6">
                
                <!-- Grid Biodata -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="bg-[#F8FAFC] p-3.5 rounded-xl border border-sky-100/80">
                        <p class="text-xs text-gray-500 mb-0.5">Nama Lengkap</p>
                        <p class="font-semibold text-gray-900 text-sm">{{ $user->nama_lengkap }}</p>
                    </div>
                    <div class="bg-[#F8FAFC] p-3.5 rounded-xl border border-sky-100/80">
                        <p class="text-xs text-gray-500 mb-0.5">Jenis Pengguna</p>
                        <p class="font-bold text-[#0284C7] uppercase text-sm">{{ $user->jenis_pengguna }}</p>
                    </div>
                    <div class="bg-[#F8FAFC] p-3.5 rounded-xl border border-sky-100/80">
                        <p class="text-xs text-gray-500 mb-0.5">NIM</p>
                        <p class="font-semibold text-gray-900 text-sm">{{ $user->nim ?? '-' }}</p>
                    </div>
                    <div class="bg-[#F8FAFC] p-3.5 rounded-xl border border-sky-100/80">
                        <p class="text-xs text-gray-500 mb-0.5">Program Studi</p>
                        <p class="font-semibold text-gray-900 text-sm">{{ $user->program_studi ?? '-' }}</p>
                    </div>
                    <div class="bg-[#F8FAFC] p-3.5 rounded-xl border border-sky-100/80">
                        <p class="text-xs text-gray-500 mb-0.5">Email</p>
                        <p class="font-semibold text-gray-900 text-sm">{{ $user->email }}</p>
                    </div>
                    <div class="bg-[#F8FAFC] p-3.5 rounded-xl border border-sky-100/80">
                        <p class="text-xs text-gray-500 mb-0.5">Nomor HP</p>
                        <p class="font-semibold text-gray-900 text-sm">{{ $user->nomor_hp }}</p>
                    </div>
                    <div class="bg-[#F8FAFC] p-3.5 rounded-xl border border-sky-100/80 md:col-span-2">
                        <p class="text-xs text-gray-500 mb-1">Status Akun</p>
                        @if($user->status_akun === 'menunggu_verifikasi')
                            <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-md text-xs font-semibold capitalize">Menunggu Verifikasi</span>
                        @elseif($user->status_akun === 'disetujui')
                            <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-md text-xs font-semibold capitalize">Disetujui</span>
                        @elseif($user->status_akun === 'ditolak')
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-md text-xs font-semibold capitalize">Ditolak</span>
                        @else
                            <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-md text-xs font-semibold capitalize">{{ str_replace('_', ' ', $user->status_akun) }}</span>
                        @endif
                    </div>
                </div>

                <!-- Foto KTM -->
                <div class="border-t border-sky-100 pt-5">
                    <p class="text-sm font-bold text-gray-800 mb-2.5">Foto Kartu Tanda Mahasiswa (KTM)</p>
                    @if($user->foto_ktm)
                        <a href="{{ Storage::url($user->foto_ktm) }}" target="_blank" class="inline-block group">
                            <img src="{{ Storage::url($user->foto_ktm) }}" alt="KTM" class="max-h-64 rounded-xl border border-sky-200 shadow-2xs group-hover:opacity-95 transition">
                            <span class="block text-xs text-[#0284C7] font-medium mt-1.5 group-hover:underline">Klik gambar untuk memperbesar ↗</span>
                        </a>
                    @else
                        <p class="text-xs text-gray-400 bg-gray-50 border border-dashed border-gray-200 rounded-xl p-4">Tidak ada foto KTM yang dilampirkan.</p>
                    @endif
                </div>

                <!-- VERIFIKASI BIAYA PENDAFTARAN SELLER NON-POLMED -->
                @if(!$user->isPolmed())
                    <div class="p-5 bg-amber-50/80 border border-amber-200 rounded-xl space-y-3">
                        <h3 class="font-bold text-sm text-amber-900">Biaya Pendaftaran Seller (Non-Polmed)</h3>
                        @if($user->has_paid_registration_fee)
                            <p class="text-xs text-emerald-700 font-semibold bg-emerald-50 border border-emerald-200 px-3 py-2 rounded-lg inline-block">
                                ✓ Sudah lunas dan disetujui.
                            </p>
                        @elseif($user->registration_fee_proof)
                            <p class="text-xs text-gray-600">Bukti transfer pendaftaran:</p>
                            <a href="{{ Storage::url($user->registration_fee_proof) }}" target="_blank" class="block">
                                <img src="{{ Storage::url($user->registration_fee_proof) }}" alt="Bukti Pendaftaran" class="max-h-64 rounded-xl border border-amber-300 shadow-2xs">
                            </a>
                            <form method="POST" action="{{ route('admin.users.approve-registration-fee', $user->id) }}" class="pt-1">
                                @csrf
                                <button type="submit" class="bg-[#0EA5E9] hover:bg-[#0284C7] text-white px-4 py-2 rounded-lg text-xs font-semibold transition shadow-xs">
                                    Setujui Biaya Pendaftaran
                                </button>
                            </form>
                        @else
                            <p class="text-xs text-gray-500">User belum mengunggah bukti pembayaran pendaftaran seller.</p>
                        @endif
                    </div>
                @endif

                <!-- AKSI VERIFIKASI AKUN -->
                <div class="border-t border-sky-100 pt-5">
                    @if($user->status_akun === 'menunggu_verifikasi')
                        <div class="space-y-5">
                            <div>
                                <h3 class="text-sm font-bold text-gray-800 mb-2">Keputusan Verifikasi Akun</h3>
                                <form method="POST" action="{{ route('admin.users.approve', $user->id) }}">
                                    @csrf
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-xs font-semibold transition shadow-xs">
                                        ✓ Setujui Akun Pengguna
                                    </button>
                                </form>
                            </div>

                            <form method="POST" action="{{ route('admin.users.reject', $user->id) }}" class="bg-red-50/60 border border-red-100 p-4 rounded-xl space-y-2.5">
                                @csrf
                                <label class="block text-xs font-bold text-red-800">Tolak Akun — Alasan Penolakan (Wajib)</label>
                                <textarea name="alasan_penolakan" rows="3" required placeholder="Tuliskan alasan penolakan verifikasi akun..."
                                          class="w-full border border-red-200 bg-white rounded-xl px-3.5 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-red-400"></textarea>
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">
                                    Tolak Akun
                                </button>
                            </form>
                        </div>
                    @elseif($user->status_akun === 'ditolak')
                        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-xs">
                            <strong>Status Ditolak:</strong> {{ $user->alasan_penolakan }}
                        </div>
                    @elseif($user->status_akun === 'disetujui')
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-xl text-xs font-medium">
                            ✓ Akun ini sudah disetujui.
                        </div>
                    @endif
                </div>

            </div>
        </div>
@endsection
