<?php

namespace App\Livewire\Post;

use Livewire\Component;
use App\Models\Post;

class ModalPost extends Component
{
    public $show = false;
    public $postId;
    public $title;
    public $body;

    protected $rules = [
        'title' => 'required|string|max:255',
        'body' => 'nullable|string',
    ];

    protected $listeners = [
        'openPostModal' => 'open',
    ];

    public function open($postId = null)
    {
        $this->resetValidation();
        $this->postId = $postId;
        if ($postId) {
            $post = Post::find($postId);
            if ($post) {
                $this->title = $post->title;
                $this->body = $post->body;
            }
        } else {
            $this->title = '';
            $this->body = '';
        }

        $this->show = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'body' => $this->body,
        ];

        if ($this->postId) {
            $post = Post::find($this->postId);
            if ($post) $post->update($data);
        } else {
            // try to assign to current authenticated user if available
            if (auth()->check()) {
                $data['user_id'] = auth()->id();
            }
            Post::create($data);
        }

        $this->show = false;
        $this->emit('postSaved');
    }

    public function render()
    {
        return view('livewire.post.modal-post');
    }
}
