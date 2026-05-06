<?php

use Livewire\Component;
use App\Models\Transaction;

new class extends Component
{
    public function delete($id)
    {
        $expense = Transaction::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

        $expense->delete();

        session()->flash('message', 'Pengeluaran berhasil di Hapus');
        
        return redirect()->route('expense.index');
    }
    
    public function render()
    {
        return $this->view([
            'expenses' => Transaction::with('category')->expense()->latest()->paginate(5)
        ])
        ->layout('layouts.app')
        ->title('Income');
    }
};
?>

<div class="bg-white p-6 rounded-lg shadow-sm">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-red-700">Pengeluaran Terbaru</h3>
        <a href="/expense/create" wire:navigate>
            <button class="bg-red-600 text-white px-4 py-2 rounded-md text-sm hover:bg-red-700 cursor-pointer">
                + Tambah Pengeluaran
            </button>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left table-auto">
            <thead class="bg-red-50 text-red-700 text-sm border-b">
                <tr>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Catatan</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3 text-right">Pengeluaran</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                @foreach ($expenses as $expense)
                    <tr class="hover:bg-red-50 transition">
                        <td class="p-3 text-gray-700">
                            {{ \Carbon\Carbon::parse($expense->date)->translatedFormat('d F Y') }}
                        </td>

                        <td class="p-3 font-medium text-gray-900">
                            {{ $expense->note }}
                        </td>

                        <td class="p-3">
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs">
                                {{ $expense->category->name ?? '-' }}
                            </span>
                        </td>

                        <td class="p-3 text-right font-semibold text-red-600">
                            -Rp {{ $expense->formatted_amount }}
                        </td>

                        <td class="p-3 text-center">
                            <a href="/expense/edit/{{ $expense->id }}" wire:navigate class="text-red-500 hover:text-red-700 mr-2">
                                Edit
                            </a>

                            <button 
                                class="text-red-600 hover:text-red-800 cursor-pointer"
                                onclick="if (!confirm('Yakin ingin menghapus pengeluaran ini?')) { event.stopImmediatePropagation(); return false; }"
                                wire:click="delete({{ $expense->id }})"
                            >
                                Hapus
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $expenses->links() }}
        </div>
    </div>
</div>
