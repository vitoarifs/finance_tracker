<?php

use Livewire\Component;
use App\Models\Transaction;

new class extends Component
{
    public function delete($id)
    {
        $income = Transaction::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

        $income->delete();

        session()->flash('message', 'Pemasukan berhasil di Hapus');
        
        return redirect()->route('income.index');
    }
    
    public function render()
    {
        return $this->view([
            'incomes' => Transaction::with('category')->income()->latest()->paginate(5)
        ])
        ->layout('layouts.app')
        ->title('Income');
    }
};
?>

<div class="bg-white p-6 rounded-lg shadow-sm">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-800">Pemasukan Terbaru</h3>
        <a href="/income/create" wire:navigate>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 cursor-pointer">
                + Tambah Pemasukan
            </button>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left table-auto">
            <thead class="bg-gray-50 text-gray-600 text-sm border-b">
                <tr>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Catatan</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3 text-right">Pendapatan</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                @foreach ($incomes as $income)
                    <!-- Sample Row -->
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 text-gray-700">{{ \Carbon\Carbon::parse($income->date)->translatedFormat('d F Y') }}</td>
                        <td class="p-3 font-medium text-gray-900">{{ $income->note }}</td>
                        <td class="p-3">
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">{{ $income->category->name ?? '-' }}</span>
                        </td>
                        <td class="p-3 text-right font-semibold text-green-600">+Rp {{ $income->formatted_amount }}</td>
                        <td class="p-3 text-center">
                            <a href="/income/edit/{{ $income->id }}" wire:navigate class="text-blue-600 hover:text-blue-800 mr-2">
                                Edit
                            </a>
                            <button 
                            class="text-red-600 hover:text-red-800 cursor-pointer"
                            onclick="if (!confirm('Yakin ingin menghapus pemasukan ini?')) { event.stopImmediatePropagation(); return false; }"
                            wire:click="delete({{ $income->id }})"
                            >Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $incomes->links() }}
        </div>
    </div>
</div>