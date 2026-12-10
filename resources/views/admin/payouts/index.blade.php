@extends('layouts.admin')

@section('title', 'Payout Seller')

@section('content')
<div class="space-y-6">
            <!-- Judul Halaman -->
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Payout ke Seller</h2>
                <p class="text-xs text-gray-500 mt-0.5">Cairkan dana escrow ke rekening penjual setelah pesanan selesai diterima pembeli.</p>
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

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Card Tabel -->
            <div class="bg-white p-3 sm:p-6 rounded-2xl border border-sky-100 shadow-xs">
                <div class="overflow-x-auto">
                    <table class="min-w-[900px] w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="bg-[#0EA5E9] text-white text-xs uppercase">
                                <th class="px-4 py-3 rounded-l-lg font-medium">Order</th>
                                <th class="px-4 py-3 font-medium">Seller</th>
                                <th class="px-4 py-3 font-medium">Nominal</th>
                                <th class="px-4 py-3 font-medium">Metode & Tujuan</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                                <th class="px-4 py-3 rounded-r-lg font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($payouts as $p)
                                @php
                                    $sellerBank = optional($p->seller)->bankAccount;
                                    $bankName = optional($sellerBank)->nama_bank ?: $p->bank_tujuan;
                                    $bankAccountNumber = optional($sellerBank)->nomor_rekening ?: $p->nomor_rekening_tujuan;
                                    $bankAccountHolder = optional($sellerBank)->nama_pemilik ?: $p->nama_pemilik_tujuan;
                                    $hasBankDestination = filled($bankName) && filled($bankAccountNumber) && filled($bankAccountHolder);
                                    $danaNumber = optional($sellerBank)->nomor_dana;
                                    $danaAccountHolder = optional($sellerBank)->nama_pemilik_dana;
                                    $hasDanaDestination = filled($danaNumber) && filled($danaAccountHolder);
                                    $hasPayoutDestination = $hasBankDestination || $hasDanaDestination;
                                @endphp
                                <tr class="hover:bg-sky-50/40 transition align-top">
                                    <td class="px-4 py-3.5 font-semibold text-[#0284C7]">
                                        #{{ $p->order->kode_order ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 font-medium text-gray-800">
                                        {{ $p->seller->nama_lengkap ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 font-bold text-gray-900">
                                        Rp {{ number_format($p->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-xs space-y-2">
                                        @if($p->status === 'pending')
                                            @if($hasBankDestination)
                                                <div>
                                                    <div class="font-bold text-gray-800">Transfer Bank — {{ $bankName }}</div>
                                                    <div class="font-mono text-gray-700">{{ $bankAccountNumber }}</div>
                                                    <div class="text-gray-500">a.n. {{ $bankAccountHolder }}</div>
                                                </div>
                                            @endif
                                            @if($hasDanaDestination)
                                                <div>
                                                    <div class="font-bold text-gray-800">DANA</div>
                                                    <div class="font-mono text-gray-700">{{ $danaNumber }}</div>
                                                    <div class="text-gray-500">a.n. {{ $danaAccountHolder }}</div>
                                                </div>
                                            @endif
                                            @unless($hasPayoutDestination)
                                                <div class="font-medium text-red-600">Seller belum mengisi rekening bank atau DANA di Profil.</div>
                                            @endunless
                                        @else
                                            <div class="font-bold text-gray-800">
                                                {{ $p->metode_pencairan_tujuan === 'dana' ? 'DANA' : 'Transfer Bank' }}
                                            </div>
                                            <div class="font-mono text-gray-700">{{ $p->nomor_rekening_tujuan ?? '-' }}</div>
                                            <div class="text-gray-500">a.n. {{ $p->nama_pemilik_tujuan ?? '-' }}</div>
                                            @if($p->metode_pencairan_tujuan !== 'dana')
                                                <div class="text-gray-500">{{ $p->bank_tujuan ?? '-' }}</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @if($p->status === 'pending')
                                            <span class="bg-amber-100 text-amber-700 px-2.5 py-1 rounded-md text-xs font-medium capitalize">
                                                {{ $p->status }}
                                            </span>
                                        @elseif(in_array($p->status, ['transferred', 'completed', 'selesai', 'ditransfer']))
                                            <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-md text-xs font-medium capitalize">
                                                {{ $p->status }}
                                            </span>
                                        @else
                                            <span class="bg-gray-100 text-gray-700 px-2.5 py-1 rounded-md text-xs font-medium capitalize">
                                                {{ $p->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @if($p->status === 'pending' && $hasPayoutDestination)
                                            <form action="{{ route('admin.payouts.mark-transferred', $p->id) }}"
                                                  method="POST" enctype="multipart/form-data" class="space-y-2 max-w-xs">
                                                @csrf
                                                @if($hasBankDestination && $hasDanaDestination)
                                                    <label class="block text-xs font-medium text-gray-700">
                                                        Kirim melalui
                                                        <select name="metode_pencairan" required class="mt-1 block w-full rounded-lg border border-gray-300 p-2 text-xs">
                                                            <option value="bank_transfer">Transfer Bank</option>
                                                            <option value="dana">DANA</option>
                                                        </select>
                                                    </label>
                                                @elseif($hasDanaDestination)
                                                    <input type="hidden" name="metode_pencairan" value="dana">
                                                    <p class="text-xs font-medium text-gray-700">Metode pencairan: DANA</p>
                                                @else
                                                    <input type="hidden" name="metode_pencairan" value="bank_transfer">
                                                    <p class="text-xs font-medium text-gray-700">Metode pencairan: Transfer Bank</p>
                                                @endif
                                                <input type="file" name="bukti_transfer" accept="image/*" required
                                                       class="block w-full text-xs text-gray-600 border border-gray-300 rounded-lg p-1.5 bg-gray-50 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-sky-50 file:text-[#0284C7] hover:file:bg-sky-100">
                                                <button type="submit" class="bg-[#0EA5E9] hover:bg-[#0284C7] text-white px-3.5 py-1.5 rounded-lg text-xs font-medium transition shadow-xs">
                                                    Tandai Ditransfer
                                                </button>
                                            </form>
                                        @elseif($p->status === 'pending')
                                            <span class="text-xs text-amber-700">Menunggu seller melengkapi rekening bank atau DANA.</span>
                                        @elseif($p->bukti_transfer)
                                            <a href="{{ Storage::url($p->bukti_transfer) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-sky-50 hover:bg-sky-100 text-[#0284C7] border border-sky-200 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                <span>Lihat Bukti</span>
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-500">{{ $p->catatan ?? '-' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500 text-sm">Belum ada payout.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
@endsection
