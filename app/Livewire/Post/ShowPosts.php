<?php

namespace App\Livewire\Post;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Post;
use App\Models\User;

class ShowPosts extends Component
{
    use WithPagination;

    // use Tailwind theme for pagination links
    protected $paginationTheme = 'tailwind';
    public $title;
    public $searchu="";
    public $searchp="";
    public $trecodu=0;
    public $trecodp=0;
    /* public $posts;
    public $users;
 */

    public function mount($title = "Default Title")
    {
        
    }

    // Reset the corresponding paginator page when searching
    public function updatingSearchu()
    {
        $this->resetPage('usersPage');
    }

    public function updatingSearchp()
    {
        $this->resetPage('postsPage');
    }


    public function render()
    {
        // Paginate results separately to keep payload small and UI snappy
        $users = User::where('name','like','%'.$this->searchu.'%')
                    ->select('id','name','email','status')
                    ->paginate(10, ['*'], 'usersPage');

        $posts = Post::with('user:id,name')
                    ->where('title','like','%'.$this->searchp.'%')
                    ->select('id','user_id','title','body','created_at','updated_at')
                    ->paginate(10, ['*'], 'postsPage');

        // Totals
        $this->trecodu = $users->total();
        $this->trecodp = $posts->total();

        return view('livewire.post.show-posts', compact('posts', 'users'));
    }
}
