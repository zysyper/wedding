@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('header', 'Detail Pesanan')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-medium text-gray-900">Detail Pesanan #{{ $order->order_number }}</h3>
        <div class="flex space-x-3">
            <a href="{{ route('admin.orders.index') }}"
                class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            <button onclick="window.print()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-print mr-2"></i>Cetak
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informasi Pesanan -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">Informasi Pesanan</h4>
                </div>
                <div class="px-6 py-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">No. Pesanan</label>
                            <p class="text-sm text-gray-900 font-semibold">{{ $order->order_number }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                {{ $order->status === 'APPROVED' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $order->status === 'APPROVED' ? 'Disetujui' : 'Menunggu' }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pesanan</label>
                            <p class="text-sm text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pernikahan</label>
                            <p class="text-sm text-gray-900">{{ $order->wedding_date->format('d M Y') }}</p>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <h5 class="text-md font-medium text-gray-900 mb-3">Detail Paket</h5>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-start space-x-4">
                                @if ($order->catalog->image)
                                    <img src="{{ asset('storage/' . $order->catalog->image) }}"
                                        alt="{{ $order->catalog->name }}" class="w-20 h-20 object-cover rounded-lg">
                                @endif
                                <div class="flex-1">
                                    <h6 class="text-lg font-semibold text-gray-900">{{ $order->catalog->name }}</h6>
                                    <p class="text-sm text-gray-600 mt-1">{{ $order->catalog->description }}</p>
                                    <div class="mt-2">
                                        <span class="text-lg font-bold text-green-600">
                                            Rp {{ number_format($order->catalog->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($order->notes)
                        <div class="border-t pt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Tambahan</label>
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-sm text-gray-900">{{ $order->notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Informasi Pelanggan & Pembayaran -->
        <div class="space-y-6">
            <!-- Informasi Pelanggan -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">Informasi Pelanggan</h4>
                </div>
                <div class="px-6 py-4 space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <p class="text-sm text-gray-900">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <p class="text-sm text-gray-900">{{ $order->customer_email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                        <p class="text-sm text-gray-900">{{ $order->customer_phone }}</p>
                    </div>
                    @if ($order->customer_address)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                            <p class="text-sm text-gray-900">{{ $order->customer_address }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Ringkasan Pembayaran -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">Ringkasan Pembayaran</h4>
                </div>
                <div class="px-6 py-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Harga Paket</span>
                        <span class="text-sm text-gray-900">Rp
                            {{ number_format($order->catalog->price, 0, ',', '.') }}</span>
                    </div>
                    @if ($order->discount_amount > 0)
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Diskon</span>
                            <span class="text-sm text-red-600">-Rp
                                {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="border-t pt-3">
                        <div class="flex justify-between">
                            <span class="text-base font-medium text-gray-900">Total</span>
                            <span class="text-base font-bold text-green-600">Rp
                                {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Status -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">Update Status</h4>
                </div>
                <div class="px-6 py-4">
                    <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
                        @csrf
                        @method('PATCH')
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-gray-700">Status Pesanan</label>
                            <select name="status"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="REQUESTTED" {{ $order->status === 'REQUESTTED' ? 'selected' : '' }}>
                                    Menunggu Persetujuan
                                </option>
                                <option value="APPROVED" {{ $order->status === 'APPROVED' ? 'selected' : '' }}>
                                    Disetujui
                                </option>
                            </select>
                            <button type="submit"
                                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                Update Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if ($order->status === 'APPROVED')
        <div class="mt-6">
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span class="text-green-800 font-medium">Pesanan telah disetujui dan dapat diproses lebih lanjut.</span>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('styles')
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body * {
                visibility: hidden;
            }

            .print-area,
            .print-area * {
                visibility: visible;
            }

            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
    </style>
@endpush
