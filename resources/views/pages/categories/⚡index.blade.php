<?php

use Livewire\Component;
use App\Models\Category;

new class extends Component {

    public $name = '';
    public $type = 'expense';

    public $editId = null;

    public function getIncomeCategoriesProperty()
    {
        return Category::where('type', 'income')
            ->where(function ($q) {
                $q->where('user_id', auth()->id())
                  ->orWhereNull('user_id');
            })
            ->get();
    }

    public function getExpenseCategoriesProperty()
    {
        return Category::where('type', 'expense')
            ->where(function ($q) {
                $q->where('user_id', auth()->id())
                  ->orWhereNull('user_id');
            })
            ->get();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|min:2',
            'type' => 'required|in:income,expense',
        ]);

        if ($this->editId) {
            Category::where('id', $this->editId)
                ->where('user_id', auth()->id())
                ->update([
                    'name' => $this->name,
                    'type' => $this->type,
                ]);
        } else {
            Category::create([
                'user_id' => auth()->id(),
                'name' => $this->name,
                'type' => $this->type,
            ]);
        }

        $this->reset(['name']);
    }

    public function edit($id)
    {
        $cat = Category::findOrFail($id);

        if ($cat->user_id !== auth()->id()) return;

        $this->editId = $cat->id;
        $this->name = $cat->name;
        $this->type = $cat->type;
    }

    public function delete($id)
    {
        Category::where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();
    }

    public function render()
    {
        return $this->view()
        ->layout('layouts.app')
        ->title('Kategori');
    }
};
?>

<div class="max-w-5xl mx-auto p-6 space-y-6 text-gray-800">

    <h1 class="text-2xl font-bold text-gray-900">
        Kelola Kategori
    </h1>

    {{-- FORM --}}
    <div class="bg-white p-4 rounded shadow text-gray-800">
        <form wire:submit="save" class="flex gap-3">

            <input
                wire:model="name"
                type="text"
                placeholder="Nama kategori"
                class="flex-1 border p-2 rounded text-gray-800 placeholder-gray-400"
            >

            <select wire:model="type" class="border p-2 rounded text-gray-800">
                <option value="expense">Expense</option>
                <option value="income">Income</option>
            </select>

            <button class="bg-blue-500 text-white px-4 rounded">
                {{ $editId ? 'Update' : 'Tambah' }}
            </button>

            @if ($editId)
                <button type="button"
                    wire:click="$set('editId', null)"
                    class="bg-gray-200 text-gray-700 px-3 rounded">
                    Cancel
                </button>
            @endif

        </form>
    </div>

    {{-- GRID --}}
    <div class="grid md:grid-cols-2 gap-6">

        {{-- INCOME --}}
        <div class="bg-white p-4 rounded shadow text-gray-800">
            <h2 class="font-semibold mb-4 text-green-600">
                Income
            </h2>

            <ul class="divide-y">
                @foreach ($this->incomeCategories as $cat)
                    <li class="flex justify-between items-center py-2">

                        <span class="text-gray-800">
                            {{ $cat->name }}
                        </span>

                        @if ($cat->user_id)
                            <div class="flex gap-2">
                                <button
                                    wire:click="edit({{ $cat->id }})"
                                    class="text-blue-500 hover:text-blue-700 text-sm">
                                    Edit
                                </button>

                                <button
                                    wire:click="delete({{ $cat->id }})"
                                    class="text-red-500 hover:text-red-700 text-sm">
                                    Hapus
                                </button>
                            </div>
                        @endif

                    </li>
                @endforeach
            </ul>
        </div>

        {{-- EXPENSE --}}
        <div class="bg-white p-4 rounded shadow text-gray-800">
            <h2 class="font-semibold mb-4 text-red-600">
                Expense
            </h2>

            <ul class="divide-y">
                @foreach ($this->expenseCategories as $cat)
                    <li class="flex justify-between items-center py-2">

                        <span class="text-gray-800">
                            {{ $cat->name }}
                        </span>

                        @if ($cat->user_id)
                            <div class="flex gap-2">
                                <button
                                    wire:click="edit({{ $cat->id }})"
                                    class="text-blue-500 hover:text-blue-700 text-sm">
                                    Edit
                                </button>

                                <button
                                    wire:click="delete({{ $cat->id }})"
                                    class="text-red-500 hover:text-red-700 text-sm">
                                    Hapus
                                </button>
                            </div>
                        @endif

                    </li>
                @endforeach
            </ul>
        </div>

    </div>

</div>