<?php

use Livewire\Component;
use App\Models\Transaction;
use App\Models\Category;
use Livewire\Attributes\Validate;

new class extends Component
{
    public Transaction $expense;

    #[Validate('required|exists:categories,id')]
    public $category_id;

    #[Validate('required|numeric|min:0')]
    public $amount;

    #[Validate('nullable|string|max:100')]
    public $note;

    #[Validate('required|date')]
    public $date;

    public function mount($id)
    {
        $this->expense = Transaction::findOrFail($id);

        $this->category_id = $this->expense->category_id;
        $this->amount = $this->expense->amount;
        $this->note = $this->expense->note;
        $this->date = $this->expense->date;
    }

    public function update()
    {
        $this->validate();

        $this->expense->update([
            'category_id' => $this->category_id,
            'amount' => $this->amount,
            'note' => $this->note,
            'date' => $this->date,
        ]);

        session()->flash('message', 'Pemasukan berhasil di Update');

        return redirect()->route('expense.index');
    }

    public function render()
    {
        return $this->view([
            'categories' => Category::forUser()->where('type', 'expense')->get()
        ])
        ->layout('layouts.app')
        ->title('Edit Pemasukan');
    }
};
?>

<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100">
    <div class="p-8 border-b border-gray-50">
        <h2 class="text-xl font-bold text-gray-800 flex items-center">
            <span class="p-2 bg-red-100 rounded-lg mr-3">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                </svg>
            </span>
            Edit Pengeluaran
        </h2>
    </div>

    <form wire:submit="update" class="p-8 space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-2 flex items-center text-gray-800">Rp</span>
                <input wire:model="amount" type="number" name="amount" min="0"
                    class="text-gray-800 block w-full pl-8 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition">
            </div>
            @error('amount')
                <div class="bg-red-50 text-red-600 text-sm mt-2 p-3 rounded-lg border border-red-100">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4 text-gray-800">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                <input wire:model="date" type="date" name="date"
                    class="block w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select wire:model="category_id" name="category_id"
                    class="block w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>   
                    @endforeach
                </select>
                @error('category_id')
                    <div class="bg-red-50 text-red-600 text-sm mt-2 p-3 rounded-lg border border-red-100">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
            <textarea 
                wire:model="note"
                name="note"
                rows="3"
                placeholder="Contoh: Sewa kos bulan Mei"
                class="text-gray-800 block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition"
            ></textarea>

            @error('note')
                <div class="bg-red-50 text-red-600 text-sm mt-2 p-3 rounded-lg border border-red-100">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="flex items-center justify-end space-x-3 pt-4">
            <a href="/expense" wire:navigate class="px-6 py-2 text-gray-500 hover:text-gray-700 font-medium">
                Kembali
            </a>
            <button type="submit"
                class="cursor-pointer px-8 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl shadow-lg shadow-red-100 transition">
                <span wire:loading.remove wire:target="update">Simpan Perubahan</span>
                <span wire:loading wire:target="update">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>
