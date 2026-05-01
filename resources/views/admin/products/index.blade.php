@extends('layouts.admin')

@section('title', 'Sản phẩm')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Sản phẩm</h1>
            <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">{{ $products->total() }} sản phẩm</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Thêm sản phẩm
        </a>
    </div>

    <div class="bg-white dark:bg-[#212738] rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        @if($products->isEmpty())
        <div class="p-12 text-center">
            <i data-lucide="package" class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">Chưa có sản phẩm nào.</p>
        </div>
        @else
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-100 dark:border-gray-700 text-left">
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">Ảnh</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide">Sản phẩm</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden md:table-cell">Giá</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden md:table-cell">Danh mục</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide hidden lg:table-cell">Nổi bật</th>
                    <th class="px-6 py-3 text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-wide text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-b border-gray-50 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                    <td class="px-6 py-3">
                        @if($product->image)
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-14 h-14 rounded-lg object-cover">
                        @else
                        <div class="w-14 h-14 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                            <i data-lucide="image" class="w-5 h-5 text-gray-400"></i>
                        </div>
                        @endif
                    </td>
                    <td class="px-6 py-3">
                        <div class="text-sm font-semibold text-slate-800 dark:text-white">{{ $product->name }}</div>
                        @if($product->store_name)
                        <div class="text-xs text-gray-400 mt-0.5">{{ $product->store_name }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-3 hidden md:table-cell">
                        @if($product->price)
                        <span class="text-sm font-medium text-slate-700 dark:text-gray-300">{{ is_numeric($product->price) ? number_format($product->price) . 'đ' : $product->price }}</span>
                        @if($product->old_price)
                        <span class="text-xs text-gray-400 line-through ml-1">{{ is_numeric($product->old_price) ? number_format($product->old_price) . 'đ' : $product->old_price }}</span>
                        @endif
                        @else
                        <span class="text-xs text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 hidden md:table-cell">
                        @if($product->category)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400">{{ $product->category }}</span>
                        @else
                        <span class="text-xs text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 hidden lg:table-cell">
                        @if($product->is_featured)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400">
                            <i data-lucide="star" class="w-3 h-3 mr-1"></i> Featured
                        </span>
                        @endif
                        @if($product->is_flash_sale)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 ml-1">
                            <i data-lucide="zap" class="w-3 h-3 mr-1"></i> Sale
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="p-1.5 text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors" title="Sửa">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Xóa sản phẩm này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-red-600 dark:hover:text-red-400 transition-colors" title="Xóa">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($products->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">{{ $products->links() }}</div>
        @endif
        @endif
    </div>
</div>
@endsection
