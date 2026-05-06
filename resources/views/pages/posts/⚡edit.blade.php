<?php

use App\Models\Post;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;

new class extends Component
{
    use WithFileUploads;


    public Post $post;

    #[Validate('nullable|image|max:2048')]
    public $image;

    #[Validate('required|min:3')]
    public $title;

    #[Validate('required')]
    public $content;

    public function mount($id)
    {
        $this->post = Post::findOrFail($id);

        // set default value from database
        $this->title = $this->post->title;
        $this->content = $this->post->content;
    }

    public function update()
    {
        $this->validate();

        if ($this->image) {

            // delete old image
            Storage::disk('public')->delete('posts/'.$this->post->image);

            // store image
            $this->image->storeAs('posts', $this->image->hashName(), 'public');

            //get image name
            $imageName = $this->image->hashName();

        } else {
            $imageName = $this->post->image;
        }

        $this->post->update([
            'image' => $imageName,
            'title' => $this->title,
            'content' => $this->content,
        ]);

        session()->flash('message', 'Data Post Berhasil di Update');

        return redirect()->route('posts.index');
    }

    public function render()
    {
        return $this->view()
            ->layout('layouts.app')
            ->title('Edit Post');
    }
};
?>

<div class="container mx-auto mt-10 mb-10 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white border-0 rounded-xl shadow-sm overflow-hidden">
            <div class="p-6 sm:p-8">
                <form wire:submit="update" enctype="multipart/form-data">
                    
                    <!-- Input Image -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Image</label>
                        <img src="{{ asset('storage/posts/'.$post->image) }}" class="w-[40] rounded-sm">
                        <input type="file" 
                               wire:model="image"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-300 rounded-lg cursor-pointer focus:outline-none">
                        
                        @error('image')
                            <div class="bg-red-50 text-red-600 text-sm mt-2 p-3 rounded-lg border border-red-100">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Input Title -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Title</label>
                        <input type="text" 
                               wire:model="title"
                               placeholder="Enter Post Title"
                               class="w-full text-gray-700 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200">
                        
                        @error('title')
                            <div class="bg-red-50 text-red-600 text-sm mt-2 p-3 rounded-lg border border-red-100">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Input Content -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Content</label>
                        <textarea wire:model="content" 
                                  rows="5"
                                  placeholder="Enter Content Here..."
                                  class="w-full text-gray-700 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"></textarea>
                        
                        @error('content')
                            <div class="bg-red-50 text-red-600 text-sm mt-2 p-3 rounded-lg border border-red-100">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-3">
                        <button type="submit" 
                                class="px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition duration-200 uppercase text-sm tracking-wider">
                            <span wire:loading.remove wire:target="store">Update Post</span>
                            <span wire:loading wire:target="store">Updating...</span>
                        </button>
                        
                        <a href="/" 
                           wire:navigate 
                           class="px-6 py-2.5 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition duration-200 uppercase text-sm tracking-wider">
                            Back
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>