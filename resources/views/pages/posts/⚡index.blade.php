<?php

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public function delete($id) {
        $post = Post::findOrFail($id);

        $post->delete();
        
        session()->flash('message', 'Data Post Berhasil di Hapus');

        return redirect()->route('posts.index');
    }

    public function render()
    {
        return $this->view([
            'posts' => Post::latest()->paginate(5),
        ])
        ->layout('layouts.app')
        ->title('Posts List');
    }
};
?>

<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- Flash Message -->
    @if (session()->has('message'))
        <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-green-700">
            {{ session('message') }}
        </div>
    @endif

    <!-- Button -->
    <div class="mb-5">
        <a href="/create" wire:navigate
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg shadow">
            + Add New Post
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">

                <!-- Head -->
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Image</th>
                        <th class="px-6 py-3">Title</th>
                        <th class="px-6 py-3">Content</th>
                        <th class="px-6 py-3 text-center">Actions</th>
                    </tr>
                </thead>

                <!-- Body -->
                <tbody class="divide-y divide-gray-200">

                    @forelse ($posts as $post)
                        <tr class="hover:bg-gray-50">

                            <!-- Image -->
                            <td class="px-6 py-4">
                                <img src="{{ asset('/storage/posts/'.$post->image) }}"
                                     class="w-32 h-20 object-cover rounded-lg shadow">
                            </td>

                            <!-- Title -->
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $post->title }}
                            </td>

                            <!-- Content -->
                            <td class="px-6 py-4 max-w-xs truncate">
                                {!! $post->content !!}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-center space-x-2">

                                <a href="/edit/{{ $post->id }}" wire:navigate
                                   class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-md text-xs font-semibold">
                                    Edit
                                </a>
                                <button
                                    onclick="confirm('Yakin ingin menghapus data ini?') || event.stopImmediatePropagation()"
                                    wire:click="delete({{ $post->id }})"
                                    class="inline-block bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-md text-xs font-semibold">
                                    Delete
                                </button>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-500">
                                Data Post belum tersedia.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>
</div>
